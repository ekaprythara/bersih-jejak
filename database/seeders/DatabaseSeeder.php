<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\PaymentMethod;
use App\Models\Role;
use App\Models\User;
use App\Models\Service;
use App\Models\TransactionStatus;
use App\Models\PaymentStatus;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::factory()->create([
            'name' => 'Owner',
        ]);
        Role::factory()->create([
            'name' => 'Admin',
        ]);

        Branch::factory()->create([
            'name' => 'Pandu',
            'address' => 'Jalan Pandu No. 12, Sumerta Kelod, Denpasar, Bali',
            'phone_number' => '0881082058766'
        ]);
        Branch::factory()->create([
            'name' => 'Tukad Badung',
            'address' => 'Jalan Tukad Badung XX No. 8A, Dauh Puri Kelod, Denpasar, Bali',
            'phone_number' => '0881080498066'
        ]);

        User::factory()->create([
            'name' => 'Mahayana',
            'username' => 'mahayana',
            'address' => 'Jalan Mawar No. 10',
            'phone_number' => '6285877775555',
            'email' => 'mahayana@example.com',
            'role_id' => 1 // Owner
        ]);
        User::factory()->create([
            'name' => 'Yudi',
            'username' => 'yudi',
            'address' => 'Jalan Sandat',
            'phone_number' => '6285877775558',
            'email' => 'yudi@example.com',
            'role_id' => 2, // Admin
            'branch_id' => 1, // Pandu
        ]);
        User::factory()->create([
            'name' => 'Chandra',
            'username' => 'chandra',
            'address' => 'Jalan Nangka',
            'phone_number' => '6285877775557',
            'email' => 'chandra@example.com',
            'role_id' => 2, // Admin
            'branch_id' => 2, // Tukad Badung
        ]);
        User::factory()->create([
            'name' => 'Amanda',
            'username' => 'Amanda',
            'address' => 'Jalan Kepundung',
            'phone_number' => '6285877775578',
            'email' => 'Amanda@example.com',
            'role_id' => 2, // Admin
            'branch_id' => 2, // Tukad Badung
        ]);

        ExpenseCategory::factory()->create([
            "name" => "Air & Listrik"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Pemasaran"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Internet"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Pemeliharaan"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Tranportasi"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Sewa Tempat"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Administrasi"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Gaji"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Retribusi"
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Lainnya"
        ]);

        // 5. Services (Layanan, Harga, & Estimasi Hari Pengerjaan)
        Service::factory()->create([
            'name' => 'Regular Clean',
            'price' => 20000,
            'estimated_days' => 2
        ]);
        Service::factory()->create([
            'name' => 'Deep Clean',
            'price' => 35000,
            'estimated_days' => 3
        ]);
        Service::factory()->create([
            'name' => 'Hard Deep Clean',
            'price' => 40000,
            'estimated_days' => 3
        ]);

        Customer::factory()->create([
            'name'         => 'Budi Santoso',
            'phone_number' => '6281234567890',
            'notes'        => 'Pelanggan langganan ramah, selalu bayar lunas di awal dan tidak pernah ribet.',
            'status'       => true,
        ]);
        Customer::factory()->create([
            'name'         => 'Siti Aminah',
            'phone_number' => '6281234567891',
            'notes'        => null,
            'status'       => true,
        ]);
        Customer::factory()->create([
            'name'         => 'Ahmad Fauzi',
            'phone_number' => '6281234567892',
            'notes'        => 'Cukup perfeksionis, pastikan mid-sole benar-benar bersih sebelum diserahkan.',
            'status'       => true,
        ]);
        Customer::factory()->create([
            'name'         => 'Dewi Lestari',
            'phone_number' => '6281234567893',
            'notes'        => null,
            'status'       => true,
        ]);
        Customer::factory()->create([
            'name'         => 'Kadek Arta',
            'phone_number' => '6281234567894',
            'notes'        => 'Blacklist: Pernah komplain kasar dan menuduh toko merusak lem sepatu padahal sudah lapuk dari awal.',
            'status'       => false,
        ]);
        Customer::factory()->create([
            'name'         => 'Rina Wijaya',
            'phone_number' => '6281234567895',
            'notes'        => 'Pelanggan baik, sering bawa 3-4 pasang sepatu sekaligus tiap bulan.',
            'status'       => true,
        ]);
        Customer::factory()->create([
            'name'         => 'Eko Prasetyo',
            'phone_number' => '6285175007508',
            'notes'        => null,
            'status'       => true,
        ]);
        Customer::factory()->create([
            'name'         => 'Siska Melina',
            'phone_number' => '6281234567897',
            'notes'        => 'Sering komplain masalah waktu pengerjaan, selalu minta didahulukan meski ambil paket reguler.',
            'status'       => false,
        ]);
        Customer::factory()->create([
            'name'         => 'Doni Setiawan',
            'phone_number' => '6281234567898',
            'notes'        => null,
            'status'       => true,
        ]);
        Customer::factory()->create([
            'name'         => 'Putri Utami',
            'phone_number' => '6281234567899',
            'notes'        => 'Pernah komplain warna suede agak pudar, wajib konfirmasi risiko bahan sebelum cuci.',
            'status'       => true,
        ]);

        TransactionStatus::factory()->create(['name' => 'Pending']);
        TransactionStatus::factory()->create(['name' => 'Proses']);
        TransactionStatus::factory()->create(['name' => 'Selesai']);

        PaymentStatus::factory()->create(['name' => 'Belum Lunas']);
        PaymentStatus::factory()->create(['name' => 'Lunas']);

        PaymentMethod::factory()->create(['name' => 'Transfer Bank']);
        PaymentMethod::factory()->create(['name' => 'QRIS']);
        PaymentMethod::factory()->create(['name' => 'Cash']);

        // // 1. Buat data transaksi dulu
        // $lastMonthTransactions = Transaction::factory()->count(5)->lastMonth()->create();
        // $thisMonthTransactions = Transaction::factory()->count(10)->thisMonth()->create();

        // // 2. Hitung total nominal transaksi per periode
        // $lastMonthRevenue = $lastMonthTransactions->sum('total_amount');
        // $thisMonthRevenue = $thisMonthTransactions->sum('total_amount');

        // // 3. Tentukan batas pengeluaran (misal maks 50% dari pendapatan)
        // $lastMonthMaxExpense = (int) floor($lastMonthRevenue * 0.5);
        // $thisMonthMaxExpense = (int) floor($thisMonthRevenue * 0.5);

        // // 4. Bagi rata nominal pengeluaran agar akumulasinya tidak melebihi batas
        // $lastMonthCount = 3;
        // $thisMonthCount = 5;

        // $lastMonthPerItem = max(10000, (int) floor($lastMonthMaxExpense / $lastMonthCount));
        // $thisMonthPerItem = max(10000, (int) floor($thisMonthMaxExpense / $thisMonthCount));

        // Expense::factory()
        //     ->count($lastMonthCount)
        //     ->lastMonth()
        //     ->state(['amount' => $lastMonthPerItem])
        //     ->create();

        // Expense::factory()
        //     ->count($thisMonthCount)
        //     ->thisMonth()
        //     ->state(['amount' => $thisMonthPerItem])
        //     ->create();

        $transactions = [
            // Cabang 1: Pandu (5 transaksi)
            [
                'invoice_number'        => 'INV-20261204-0001',
                'customer_id'           => 1,
                'transaction_date'      => '2026-12-01',
                'pickup_date'           => '2026-12-03',
                'service_id'            => 1, // Regular Clean (20000)
                'shoe_count'            => 1,
                'total_amount'          => 20000,
                'discount'              => null,
                'branch_id'             => 1, // Pandu
                'payment_method_id'     => 2, // QRIS
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 3, // Selesai
                'user_id'               => 2, // Yudi
                'description'           => 'Lunas bayar pakai QRIS di cabang Pandu.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0002',
                'customer_id'           => 2,
                'transaction_date'      => '2026-12-02',
                'pickup_date'           => '2026-12-05',
                'service_id'            => 2, // Deep Clean (35000)
                'shoe_count'            => 2,
                'total_amount'          => 70000,
                'discount'              => null,
                'branch_id'             => 1, // Pandu
                'payment_method_id'     => 3, // Cash
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 2, // Proses
                'user_id'               => 1, // Mahayana
                'description'           => 'Lunas bayar cash / tunai di cabang Pandu.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0003',
                'customer_id'           => 3,
                'transaction_date'      => '2026-12-03',
                'pickup_date'           => '2026-12-06',
                'service_id'            => 3, // Hard Deep Clean (40000)
                'shoe_count'            => 1,
                'total_amount'          => 40000,
                'discount'              => null,
                'branch_id'             => 1, // Pandu
                'payment_method_id'     => null,
                'payment_status_id'     => 1, // Belum Lunas
                'transaction_status_id' => 1, // Pending
                'user_id'               => 2, // Yudi
                'description'           => 'Belum lunas, belum ada metode pembayaran.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0004',
                'customer_id'           => 4,
                'transaction_date'      => '2026-12-03',
                'pickup_date'           => '2026-12-05',
                'service_id'            => 1, // Regular Clean (20000)
                'shoe_count'            => 2,
                'total_amount'          => 35000,
                'discount'              => 5000,
                'branch_id'             => 1, // Pandu
                'payment_method_id'     => 1, // Transfer Bank
                'payment_status_id'     => 1, // Belum Lunas
                'transaction_status_id' => 2, // Proses
                'user_id'               => 4, // Amanda
                'description'           => 'Belum lunas, rencana pelunasan via transfer bank.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0005',
                'customer_id'           => 6,
                'transaction_date'      => '2026-12-04',
                'pickup_date'           => '2026-12-07',
                'service_id'            => 2, // Deep Clean (35000)
                'shoe_count'            => 1,
                'total_amount'          => 35000,
                'discount'              => null,
                'branch_id'             => 1, // Pandu
                'payment_method_id'     => 2, // QRIS
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 2, // Proses
                'user_id'               => 3, // Chandra
                'description'           => 'Lunas bayar pakai QRIS.',
                'image_before'          => null,
                'image_after'           => null,
            ],

            // Cabang 2: Tukad Badung (5 transaksi)
            [
                'invoice_number'        => 'INV-20261204-0006',
                'customer_id'           => 5,
                'transaction_date'      => '2026-12-01',
                'pickup_date'           => '2026-12-04',
                'service_id'            => 2, // Deep Clean (35000)
                'shoe_count'            => 1,
                'total_amount'          => 35000,
                'discount'              => null,
                'branch_id'             => 2, // Tukad Badung
                'payment_method_id'     => 3, // Cash
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 3, // Selesai
                'user_id'               => 3, // Chandra
                'description'           => 'Lunas bayar tunai / cash di Tukad Badung.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0007',
                'customer_id'           => 7,
                'transaction_date'      => '2026-12-02',
                'pickup_date'           => '2026-12-05',
                'service_id'            => 3, // Hard Deep Clean (40000)
                'shoe_count'            => 2,
                'total_amount'          => 70000,
                'discount'              => 10000,
                'branch_id'             => 2, // Tukad Badung
                'payment_method_id'     => 2, // QRIS
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 2, // Proses
                'user_id'               => 4, // Amanda
                'description'           => 'Lunas bayar pakai QRIS dengan diskon.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0008',
                'customer_id'           => 8,
                'transaction_date'      => '2026-12-03',
                'pickup_date'           => '2026-12-05',
                'service_id'            => 1, // Regular Clean (20000)
                'shoe_count'            => 1,
                'total_amount'          => 20000,
                'discount'              => null,
                'branch_id'             => 2, // Tukad Badung
                'payment_method_id'     => null,
                'payment_status_id'     => 1, // Belum Lunas
                'transaction_status_id' => 1, // Pending
                'user_id'               => 1, // Mahayana
                'description'           => 'Belum lunas, antrean masih pending.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0009',
                'customer_id'           => 9,
                'transaction_date'      => '2026-12-03',
                'pickup_date'           => '2026-12-06',
                'service_id'            => 2, // Deep Clean (35000)
                'shoe_count'            => 1,
                'total_amount'          => 35000,
                'discount'              => null,
                'branch_id'             => 2, // Tukad Badung
                'payment_method_id'     => 3, // Cash
                'payment_status_id'     => 1, // Belum Lunas
                'transaction_status_id' => 2, // Proses
                'user_id'               => 3, // Chandra
                'description'           => 'Belum lunas (DP / bayar tunai saat ambil).',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261204-0010',
                'customer_id'           => 10,
                'transaction_date'      => '2026-12-04',
                'pickup_date'           => '2026-12-07',
                'service_id'            => 3, // Hard Deep Clean (40000)
                'shoe_count'            => 1,
                'total_amount'          => 40000,
                'discount'              => null,
                'branch_id'             => 2, // Tukad Badung
                'payment_method_id'     => 2, // QRIS
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 3, // Selesai
                'user_id'               => 4, // Amanda
                'description'           => 'Lunas bayar pakai QRIS dan sudah selesai.',
                'image_before'          => null,
                'image_after'           => null,
            ],
        ];

        foreach ($transactions as $transaction) {
            Transaction::factory()->create($transaction);
        }
        $lastMonthTransactions = [
            // Bulan Lalu (November 2026) - Cabang 1: Pandu
            [
                'invoice_number'        => 'INV-20261128-0001',
                'customer_id'           => 1,
                'transaction_date'      => '2026-11-28',
                'pickup_date'           => '2026-11-30',
                'service_id'            => 1, // Regular Clean (20000)
                'shoe_count'            => 2,
                'total_amount'          => 40000,
                'discount'              => null,
                'branch_id'             => 1, // Pandu
                'payment_method_id'     => 2, // QRIS
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 3, // Selesai
                'user_id'               => 2, // Yudi
                'description'           => 'Transaksi November (lunas QRIS) di cabang Pandu.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261129-0002',
                'customer_id'           => 3,
                'transaction_date'      => '2026-11-29',
                'pickup_date'           => '2026-12-02',
                'service_id'            => 2, // Deep Clean (35000)
                'shoe_count'            => 1,
                'total_amount'          => 35000,
                'discount'              => null,
                'branch_id'             => 1, // Pandu
                'payment_method_id'     => 3, // Cash
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 3, // Selesai
                'user_id'               => 1, // Mahayana
                'description'           => 'Transaksi November (lunas cash) di cabang Pandu.',
                'image_before'          => null,
                'image_after'           => null,
            ],

            // Bulan Lalu (November 2026) - Cabang 2: Tukad Badung
            [
                'invoice_number'        => 'INV-20261128-0003',
                'customer_id'           => 6,
                'transaction_date'      => '2026-11-28',
                'pickup_date'           => '2026-12-01',
                'service_id'            => 3, // Hard Deep Clean (40000)
                'shoe_count'            => 1,
                'total_amount'          => 40000,
                'discount'              => null,
                'branch_id'             => 2, // Tukad Badung
                'payment_method_id'     => 1, // Transfer Bank
                'payment_status_id'     => 2, // Lunas
                'transaction_status_id' => 3, // Selesai
                'user_id'               => 3, // Chandra
                'description'           => 'Transaksi November (lunas transfer bank) di Tukad Badung.',
                'image_before'          => null,
                'image_after'           => null,
            ],
            [
                'invoice_number'        => 'INV-20261130-0004',
                'customer_id'           => 9,
                'transaction_date'      => '2026-11-30',
                'pickup_date'           => '2026-12-02',
                'service_id'            => 1, // Regular Clean (20000)
                'shoe_count'            => 1,
                'total_amount'          => 20000,
                'discount'              => null,
                'branch_id'             => 2, // Tukad Badung
                'payment_method_id'     => 2, // QRIS
                'payment_status_id'     => 1, // Belum Lunas
                'transaction_status_id' => 2, // Proses
                'user_id'               => 4, // Amanda
                'description'           => 'Transaksi akhir November (belum lunas) di Tukad Badung.',
                'image_before'          => null,
                'image_after'           => null,
            ],
        ];

        foreach ($lastMonthTransactions as $transaction) {
            Transaction::factory()->create($transaction);
        }

        Expense::factory()->create([
            'expense_date'        => '2026-12-02',
            'description'         => 'Pembelian detergen khusus suede dan sikat halus cabang Denpasar.',
            'expense_category_id' => 2, // Pemasaran
            'amount'              => 240000,
            'user_id'             => 1,
            'branch_id'           => 1,
            'image'               => null,
        ]);

        Expense::factory()->create([
            'expense_date'        => '2026-12-01',
            'description'         => 'Tagihan listrik dan air operasional bulanan.',
            'expense_category_id' => 1, // Air & Listrik
            'amount'              => 1350000,
            'user_id'             => 1,
            'branch_id'           => 1,
            'image'               => null,
        ]);

        Expense::factory()->create([
            'expense_date'         => '2026-11-29',
            'description'          => 'Pengadaan paper bag, plastik pelindung sepatu, dan stiker label.',
            'expense_category_id'  => 1,
            'amount'               => 425000,
            'user_id'              => 2,
            'branch_id'            => 1,
            'image'                => null,
        ]);

        Expense::factory()->create([
            'expense_date'         => '2026-11-27',
            'description'          => 'Servis mesin pengering sepatu dan pembersihan exhaust.',
            'expense_category_id'  => 3,
            'amount'               => 550000,
            'user_id'              => 2,
            'branch_id'            => 2,
            'image'                => null,
        ]);

        Expense::factory()->create([
            'expense_date'         => '2026-11-24',
            'description'          => 'Konsumsi lembur staf saat lonjakan order akhir pekan.',
            'expense_category_id'  => 4,
            'amount'               => 180000,
            'user_id'              => 1,
            'branch_id'            => 2,
            'image'                => null,
        ]);
    }
}
