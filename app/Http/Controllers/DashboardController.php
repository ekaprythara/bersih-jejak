<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\Service;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $authenticatedUserBranch = Auth::user()->branch_id ?? null;

        // Ambil input branch_id dari request, default 'all' (semua cabang)
        $branchId = $request->input('branch_id', 'all');

        // Jika user yang login adalah admin cabang tertentu, paksa gunakan cabang miliknya
        if ($authenticatedUserBranch) {
            $branchId = $authenticatedUserBranch;
        }

        // Tentukan rentang waktu: Bulan ini dan 1 bulan sebelumnya
        $now = Carbon::now();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        $previousMonthDate = (clone $now)->subMonth();
        $prevMonth = $previousMonthDate->month;
        $prevYear = $previousMonthDate->year;

        // Query dasar transaksi bulan ini (tanpa eager loading berlebih untuk agregasi)
        $baseMonthlyQuery = Transaction::query()
            ->whereMonth('transaction_date', $currentMonth)
            ->whereYear('transaction_date', $currentYear);

        if ($branchId && $branchId !== 'all') {
            $baseMonthlyQuery->where('branch_id', $branchId);
        }

        // 1. Kartu Keuangan (Card) - berbasis transaksi lunas
        $lunasQuery = (clone $baseMonthlyQuery)
            ->whereHas('paymentStatus', function ($query) {
                $query->whereRaw("LOWER(name) = 'lunas'");
            });

        $totalRevenue = (float) (clone $lunasQuery)->sum('total_amount');

        $totalCash = (float) (clone $lunasQuery)
            ->whereHas('paymentMethod', function ($query) {
                $query->where(function ($q) {
                    $q->whereRaw("LOWER(name) LIKE '%cash%'")
                        ->orWhereRaw("LOWER(name) LIKE '%tunai%'");
                });
            })
            ->sum('total_amount');

        $totalTransfer = (float) (clone $lunasQuery)
            ->whereHas('paymentMethod', function ($query) {
                $query->where(function ($q) {
                    $q->whereRaw("LOWER(name) LIKE '%transfer%'")
                        ->orWhereRaw("LOWER(name) LIKE '%bca%'")
                        ->orWhereRaw("LOWER(name) LIKE '%bank%'");
                });
            })
            ->sum('total_amount');

        $expenseQuery = Expense::query()
            ->whereMonth('expense_date', $currentMonth)
            ->whereYear('expense_date', $currentYear);

        if ($branchId && $branchId !== 'all') {
            $expenseQuery->where('branch_id', $branchId);
        }

        $totalExpense = (float) $expenseQuery->sum('amount');
        $netProfit = $totalRevenue - $totalExpense;

        // 2. Grafik Status Pengerjaan (Bulan ini)
        $statusPengerjaanRaw = (clone $baseMonthlyQuery)
            ->select('transaction_status_id', DB::raw('COUNT(*) as total'))
            ->groupBy('transaction_status_id')
            ->with('transactionStatus')
            ->get();

        $statusPengerjaan = $statusPengerjaanRaw->map(function ($item) {
            $name = $item->transactionStatus->name ?? 'Unknown';
            $lowerName = strtolower($name);

            $color = '#f59e0b'; // Oranye
            if (str_contains($lowerName, 'selesai') || str_contains($lowerName, 'sukses') || str_contains($lowerName, 'completed')) {
                $color = '#10b981'; // Hijau
            } elseif (str_contains($lowerName, 'pending') || str_contains($lowerName, 'batal') || str_contains($lowerName, 'cancel')) {
                $color = '#ef4444'; // Merah
            }

            return [
                'name' => $name,
                'value' => (int) $item->total,
                'color' => $color,
            ];
        });

        // 3. Grafik Layanan Terlaris (Bulan Sekarang + 1 Bulan Sebelumnya)
        $layananTerlaris = Service::withCount(['transactions' => function ($q) use ($currentMonth, $currentYear, $prevMonth, $prevYear, $branchId) {
            $q->where(function ($subQ) use ($currentMonth, $currentYear, $prevMonth, $prevYear) {
                $subQ->where(function ($q1) use ($currentMonth, $currentYear) {
                    $q1->whereMonth('transaction_date', $currentMonth)
                        ->whereYear('transaction_date', $currentYear);
                })->orWhere(function ($q2) use ($prevMonth, $prevYear) {
                    $q2->whereMonth('transaction_date', $prevMonth)
                        ->whereYear('transaction_date', $prevYear);
                });
            });

            if ($branchId && $branchId !== 'all') {
                $q->where('branch_id', $branchId);
            }
        }])
            ->having('transactions_count', '>', 0)
            ->orderBy('transactions_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($service) {
                return [
                    'name' => $service->name,
                    'total' => (int) $service->transactions_count,
                ];
            });

        // 4. Grafik Pendapatan Bulanan (Dinamis 5 bulan terakhir, 1 query agregasi)
        $allBranches = Branch::orderBy('name')->get(['id', 'name']);
        $targetBranches = ($branchId && $branchId !== 'all')
            ? $allBranches->where('id', $branchId)
            : $allBranches;

        $startPeriod = (clone $now)->subMonths(4)->startOfMonth();
        $endPeriod = (clone $now)->endOfMonth();

        $monthlyRevenuesRaw = Transaction::query()
            ->select(
                'branch_id',
                DB::raw('YEAR(transaction_date) as year_num'),
                DB::raw('MONTH(transaction_date) as month_num'),
                DB::raw('SUM(total_amount) as total_amount')
            )
            ->whereBetween('transaction_date', [$startPeriod, $endPeriod])
            ->when($branchId && $branchId !== 'all', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->groupBy('branch_id', DB::raw('YEAR(transaction_date)'), DB::raw('MONTH(transaction_date)'))
            ->get();

        // Map lookup: [$year][$month][$branchId] = total
        $revenueMap = [];
        foreach ($monthlyRevenuesRaw as $row) {
            $revenueMap[(int) $row->year_num][(int) $row->month_num][(int) $row->branch_id] = (int) $row->total_amount;
        }

        $pendapatanBulanan = [];
        for ($i = 4; $i >= 0; $i--) {
            $date = (clone $now)->subMonths($i);
            $m = (int) $date->month;
            $y = (int) $date->year;
            $monthName = $date->translatedFormat('M');

            $row = ['month' => $monthName];

            foreach ($targetBranches as $branch) {
                $row[$branch->name] = $revenueMap[$y][$m][$branch->id] ?? 0;
            }

            $pendapatanBulanan[] = $row;
        }

        return Inertia::render('dashboard', [
            'card' => [
                'total_revenue' => $totalRevenue,
                'total_expense' => $totalExpense,
                'net_profit' => $netProfit,
                'total_cash' => $totalCash,
                'total_transfer' => $totalTransfer,
            ],
            'charts' => [
                'status_pengerjaan' => $statusPengerjaan,
                'layanan_terlaris' => $layananTerlaris,
                'pendapatan_bulanan' => $pendapatanBulanan,
            ],
            'branches' => $allBranches,
            'filters' => [
                'branch_id' => $branchId,
            ],
        ]);
    }
}
