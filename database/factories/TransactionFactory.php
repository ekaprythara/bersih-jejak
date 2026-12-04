<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\PaymentStatus;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $descriptions = [
            'Sepatu putih agak kotor, minta extra cleaning di bagian midsole',
            'Suede berdebu, pengerjaan harus hati-hati pakai treatment khusus',
            'Treatment deep cleaning kilat untuk pemakaian mendesak',
            'Kondisi sol agak menguning, perlu treatment unyellowing',
            'Pencucian standar sepatu kanvas regular',
            'Sepatu kena noda luntur, butuh penanganan khusus',
            'Pembersihan tali dan bagian dalam sepatu secara menyeluruh',
            'Cuci pasang sepatu olahraga/running, treatment wangi ekstra',
        ];

        $transactionDate = $this->faker->dateTimeBetween('-1 month', 'now');
        $datePayload = $this->buildDateAttributes($transactionDate);

        $shoeCount = $this->faker->numberBetween(1, 5);
        $pricePerShoe = $this->faker->randomElement([25000, 35000, 50000, 75000, 100000]);
        $subtotal = $shoeCount * $pricePerShoe;

        $possibleDiscounts = [0, 0, 5000, 10000, 15000, 20000];
        $discount = $this->faker->randomElement($possibleDiscounts);
        if ($discount > $subtotal) {
            $discount = 0;
        }

        $totalAmount = $subtotal - $discount;

        $branch = Branch::inRandomOrder()->first();
        $branchId = $branch?->id ?? 1;

        $user = User::where('branch_id', $branchId)->inRandomOrder()->first();
        $userId = $user?->id ?? (User::inRandomOrder()->first()?->id ?? 1);

        return array_merge($datePayload, [
            'customer_id' => Customer::inRandomOrder()->first()?->id ?? 1,
            'service_id' => Service::inRandomOrder()->first()?->id ?? 1,
            'shoe_count' => $shoeCount,
            'total_amount' => $totalAmount,
            'discount' => $discount,
            'branch_id' => $branchId,
            'payment_method_id' => PaymentMethod::inRandomOrder()->first()?->id ?? 3,
            'payment_status_id' => PaymentStatus::inRandomOrder()->first()?->id ?? 1,
            'transaction_status_id' => TransactionStatus::inRandomOrder()->first()?->id ?? 1,
            'user_id' => $userId,
            'description' => $this->faker->randomElement($descriptions),
            'image_before' => null,
            'image_after' => null,
        ]);
    }

    /**
     * State untuk transaksi 1 bulan lalu (bulan kemarin).
     */
    public function lastMonth(): static
    {
        return $this->state(function () {
            $startOfLastMonth = now()->subMonthNoOverflow()->startOfMonth();
            $endOfLastMonth = now()->subMonthNoOverflow()->endOfMonth();

            $transactionDate = $this->faker->dateTimeBetween($startOfLastMonth, $endOfLastMonth);

            return $this->buildDateAttributes($transactionDate);
        });
    }

    /**
     * State untuk transaksi bulan ini (sampai hari ini).
     */
    public function thisMonth(): static
    {
        return $this->state(function () {
            $startOfThisMonth = now()->startOfMonth();
            $endOfThisMonth = now();

            $transactionDate = $this->faker->dateTimeBetween($startOfThisMonth, $endOfThisMonth);

            return $this->buildDateAttributes($transactionDate);
        });
    }

    /**
     * Helper untuk menyelaraskan invoice_number, transaction_date, pickup_date, dan timestamps.
     *
     * @return array<string, string>
     */
    private function buildDateAttributes(DateTimeInterface $transactionDate): array
    {
        $date = Carbon::instance($transactionDate);
        $datePart = $date->format('Ymd');
        $invoiceNumber = 'TRX-' . $datePart . $this->faker->unique()->numberBetween(1000, 9999);

        $pickupDate = $date->copy()->addDays(rand(1, 4));
        $timestamp = $date->format('Y-m-d H:i:s');

        return [
            'invoice_number' => $invoiceNumber,
            'transaction_date' => $date->format('Y-m-d'),
            'pickup_date' => $pickupDate->format('Y-m-d'),
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
    }
}
