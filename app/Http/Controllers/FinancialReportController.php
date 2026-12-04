<?php

namespace App\Http\Controllers;

use App\Exports\FinancialReportExport;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class FinancialReportController extends Controller
{
    /**
     * Helper terpusat untuk menentukan filter & kalkulasi data berdasarkan Role (Owner vs Admin)
     */
    private function getReportData(Request $request): array
    {
        $user = Auth::user();
        $isOwner = (bool) $user->is_owner;
        $today = Carbon::today()->toDateString();

        // 1. Tentukan Filter Tanggal & Cabang berdasarkan Role
        if ($isOwner) {
            $startDate = $this->parseDateOrDefault($request->input('start_date'), $today);
            $endDate = $this->parseDateOrDefault($request->input('end_date'), $startDate);

            if ($startDate > $endDate) {
                [$startDate, $endDate] = [$endDate, $startDate];
            }

            $branchId = $request->input('branch_id', 'all');
        } else {
            // Admin: Kunci ke hari ini dan cabang user
            $startDate = $today;
            $endDate = $today;
            $branchId = $user->branch_id ? (string) $user->branch_id : 'all';
        }

        // 2. Query Dasar Transaksi & Pengeluaran
        $transactionQuery = Transaction::query()
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate);

        $expenseQuery = Expense::query()
            ->whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate);

        // 3. Terapkan Filter Cabang
        if (!$isOwner && $user->branch_id) {
            $transactionQuery->where('branch_id', $user->branch_id);
            $expenseQuery->where('branch_id', $user->branch_id);
        } elseif ($branchId && $branchId !== 'all') {
            $transactionQuery->where('branch_id', $branchId);
            $expenseQuery->where('branch_id', $branchId);
        }

        // 4. Hitung Pendapatan Lunas ('Lunas') & Total Diskon
        // Sesuai seeder: PaymentMethod -> 'Transfer Bank', 'QRIS', 'Cash'
        $paidTransactionQuery = (clone $transactionQuery)->whereHas('paymentStatus', function ($query) {
            $query->whereRaw("LOWER(name) = 'lunas'");
        });

        $totalDiscount = (float) (clone $paidTransactionQuery)->sum('discount');

        $cashRevenue = (float) (clone $paidTransactionQuery)->whereHas('paymentMethod', function ($query) {
            $query->whereRaw("LOWER(name) = 'cash'");
        })->sum('total_amount');

        $transferRevenue = (float) (clone $paidTransactionQuery)->whereHas('paymentMethod', function ($query) {
            $query->whereRaw("LOWER(name) = 'transfer bank'");
        })->sum('total_amount');

        $qrisRevenue = (float) (clone $paidTransactionQuery)->whereHas('paymentMethod', function ($query) {
            $query->whereRaw("LOWER(name) = 'qris'");
        })->sum('total_amount');

        $totalRevenue = $cashRevenue + $transferRevenue + $qrisRevenue;

        // 5. Hitung Pengeluaran per Kategori (sesuai ExpenseCategory di seeder)
        $categories = ExpenseCategory::all();
        $expenses = $categories->map(function ($category) use ($expenseQuery) {
            $amount = (float) (clone $expenseQuery)
                ->where('expense_category_id', $category->id)
                ->sum('amount');

            return [
                'id' => $category->id,
                'name' => $category->name,
                'amount' => $amount,
            ];
        });

        $totalExpense = (float) $expenses->sum('amount');
        $netProfit = $totalRevenue - $totalExpense;

        // 6. Nama Cabang & Label Periode untuk PDF/Export
        $selectedBranchName = 'Semua Cabang';
        if (!$isOwner && $user->branch_id) {
            $selectedBranchName = Branch::find($user->branch_id)?->name ?? 'Cabang';
        } elseif ($branchId && $branchId !== 'all') {
            $selectedBranchName = Branch::find($branchId)?->name ?? 'Semua Cabang';
        }

        $periodLabel = $startDate === $endDate
            ? Carbon::parse($startDate)->translatedFormat('d F Y')
            : Carbon::parse($startDate)->translatedFormat('d M Y') . ' - ' . Carbon::parse($endDate)->translatedFormat('d M Y');

        return [
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'branch_id' => $branchId,
            ],
            'summary' => [
                'cashRevenue' => $cashRevenue,
                'digitalRevenue' => [
                    'transferRevenue' => $transferRevenue,
                    'qrisRevenue' => $qrisRevenue,
                ],
                'totalDiscount' => $totalDiscount,
                'totalRevenue' => $totalRevenue,
                'expenses' => $expenses,
                'totalExpense' => $totalExpense,
                'netProfit' => $netProfit,
            ],
            'meta' => [
                'selectedBranchName' => $selectedBranchName,
                'periodLabel' => $periodLabel,
            ],
        ];
    }

    private function parseDateOrDefault(?string $date, string $default): string
    {
        if (!$date) {
            return $default;
        }

        try {
            return Carbon::parse($date)->toDateString();
        } catch (\Throwable) {
            return $default;
        }
    }

    public function index(Request $request)
    {
        $data = $this->getReportData($request);

        return Inertia::render('financial-report', [
            'branches' => Branch::get(['id', 'name']),
            'filters' => $data['filters'],
            'summary' => $data['summary'],
            'meta' => $data['meta'],
        ]);
    }

    public function printPdf(Request $request)
    {
        $data = $this->getReportData($request);

        $pdf = Pdf::loadView('prints.financial-report.financial-report', [
            'cashRevenue' => $data['summary']['cashRevenue'],
            'transferRevenue' => $data['summary']['digitalRevenue']['transferRevenue'],
            'qrisRevenue' => $data['summary']['digitalRevenue']['qrisRevenue'],
            'totalDiscount' => $data['summary']['totalDiscount'],
            'totalRevenue' => $data['summary']['totalRevenue'],
            'expenses' => $data['summary']['expenses']->filter(fn($e) => $e['amount'] > 0),
            'totalExpense' => $data['summary']['totalExpense'],
            'netProfit' => $data['summary']['netProfit'],
            'selectedBranchName' => $data['meta']['selectedBranchName'],
            'selectedPeriodLabel' => $data['meta']['periodLabel'],
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-keuangan-' . $data['filters']['start_date'] . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getReportData($request);
        $filters = $data['filters'];

        $fileName = $filters['start_date'] === $filters['end_date']
            ? 'Laporan-Keuangan-' . $filters['start_date'] . '.xlsx'
            : 'Laporan-Keuangan-' . $filters['start_date'] . '-sd-' . $filters['end_date'] . '.xlsx';

        return Excel::download(
            new FinancialReportExport($filters['start_date'], $filters['end_date'], $filters['branch_id']),
            $fileName
        );
    }
}
