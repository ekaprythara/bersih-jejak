<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Expense::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $descriptions = [
            'Pembelian cairan pembersih khusus suede dan leather',
            'Belanja sikat pembersih sepatu berbagai ukuran',
            'Pembelian plastik packaging dan silica gel',
            'Pengisian token listrik bulanan cabang',
            'Pembelian deterjen dan pewangi cuci sepatu',
            'Biaya perawatan dan perbaikan mesin cuci sepatu',
            'Pembelian alat pelindung tangan (sarung tangan latex)',
            'Biaya langganan air bersih bulanan',
            'Pembelian tisu magic dan kain mikrofiber',
            'Belanja ATK (nota, nota kontan, dan pulpen)',
            'Pembelian cairan unyellowing sol sepatu',
            'Biaya tak terduga operasional harian cabang',
        ];

        $multipliers = [5000, 10000, 25000, 50000, 100000];
        $chosenMultiplier = $this->faker->randomElement($multipliers);
        $randomFactor = $this->faker->numberBetween(1, 15);
        $amount = $chosenMultiplier * $randomFactor;
        if ($amount < 10000) {
            $amount = 50000;
        }

        // 1. Pilih cabang terlebih dahulu secara acak
        $branch = Branch::inRandomOrder()->first();
        $branchId = $branch?->id ?? 1;

        // 2. Pilih user yang bertugas di cabang yang sama
        $user = User::where('branch_id', $branchId)->inRandomOrder()->first();
        $userId = $user?->id ?? (User::inRandomOrder()->first()?->id ?? 1);

        // 3. Buat tanggal pengeluaran dalam 1 bulan terakhir
        $expenseDate = $this->faker->dateTimeBetween('-1 month', 'now');

        return array_merge($this->buildDateAttributes($expenseDate), [
            'description' => $this->faker->randomElement($descriptions),
            'expense_category_id' => ExpenseCategory::inRandomOrder()->first()?->id ?? 1,
            'amount' => $amount,
            'branch_id' => $branchId,
            'user_id' => $userId,
            'image' => null,
        ]);
    }

    /**
     * State untuk pengeluaran 1 bulan lalu.
     */
    public function lastMonth(): static
    {
        return $this->state(function () {
            $startOfLastMonth = now()->subMonthNoOverflow()->startOfMonth();
            $endOfLastMonth = now()->subMonthNoOverflow()->endOfMonth();

            $expenseDate = $this->faker->dateTimeBetween($startOfLastMonth, $endOfLastMonth);

            return $this->buildDateAttributes($expenseDate);
        });
    }

    /**
     * State untuk pengeluaran bulan ini (sampai hari ini).
     */
    public function thisMonth(): static
    {
        return $this->state(function () {
            $startOfThisMonth = now()->startOfMonth();
            $endOfThisMonth = now();

            $expenseDate = $this->faker->dateTimeBetween($startOfThisMonth, $endOfThisMonth);

            return $this->buildDateAttributes($expenseDate);
        });
    }

    /**
     * Helper untuk menyelaraskan expense_date dan timestamps.
     *
     * @return array<string, string>
     */
    private function buildDateAttributes(DateTimeInterface $expenseDate): array
    {
        $date = Carbon::instance($expenseDate);
        $timestamp = $date->format('Y-m-d H:i:s');

        return [
            'expense_date' => $date->format('Y-m-d'),
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
    }
}
