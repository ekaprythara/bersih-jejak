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

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ini adalah contoh data awal

        // Hak Akses
        Role::factory()->create([
            "name" => "Owner",
        ]);
        Role::factory()->create([
            "name" => "Admin",
        ]);

        // Cabang
        Branch::factory()->create([
            "name" => "Pandu",
            "address" => "Jalan Pandu No. 12, Sumerta Kelod, Denpasar, Bali",
            "phone_number" => "0881082058766",
        ]);
        Branch::factory()->create([
            "name" => "Tukad Badung",
            "address" =>
                "Jalan Tukad Badung XX No. 8A, Dauh Puri Kelod, Denpasar, Bali",
            "phone_number" => "0881080498066",
        ]);

        // Pengguna sistem atau user ada owner dan admin
        User::factory()->create([
            "name" => "Mahayana",
            "username" => "mahayana",
            "address" => "Jalan Mawar No. 10",
            "phone_number" => "6285877775555",
            "email" => "mahayana@example.com",
            "role_id" => 1, // Owner
        ]);
        User::factory()->create([
            "name" => "Yudi",
            "username" => "yudi",
            "address" => "Jalan Sandat",
            "phone_number" => "6285877775558",
            "email" => "yudi@example.com",
            "role_id" => 2, // Admin
            "branch_id" => 1, // Pandu
        ]);
        User::factory()->create([
            "name" => "Chandra",
            "username" => "chandra",
            "address" => "Jalan Nangka",
            "phone_number" => "6285877775557",
            "email" => "chandra@example.com",
            "role_id" => 2, // Admin
            "branch_id" => 2, // Tukad Badung
        ]);
        User::factory()->create([
            "name" => "Amanda",
            "username" => "Amanda",
            "address" => "Jalan Kepundung",
            "phone_number" => "6285877775578",
            "email" => "Amanda@example.com",
            "role_id" => 2, // Admin
            "branch_id" => 2, // Tukad Badung
        ]);

        // Kategori Pengeluaran dipakai di Expenses (Pengeluaran)
        ExpenseCategory::factory()->create([
            "name" => "Air & Listrik",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Pemasaran",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Internet",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Pemeliharaan",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Tranportasi",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Sewa Tempat",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Administrasi",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Gaji",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Retribusi",
        ]);
        ExpenseCategory::factory()->create([
            "name" => "Lainnya",
        ]);

        // 5. Layanan (Layanan, Harga, & Estimasi Hari Pengerjaan)
        Service::factory()->create([
            "name" => "Regular Clean",
            "price" => 20000,
            "estimated_days" => 2,
        ]);
        Service::factory()->create([
            "name" => "Deep Clean",
            "price" => 35000,
            "estimated_days" => 3,
        ]);
        Service::factory()->create([
            "name" => "Hard Deep Clean",
            "price" => 40000,
            "estimated_days" => 3,
        ]);

        // Pelanggan
        Customer::factory()->create([
            "name" => "Budi Santoso",
            "phone_number" => "6281234567890",
            "notes" =>
                "Pelanggan langganan ramah, selalu bayar lunas di awal dan tidak pernah ribet.",
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Siti Aminah",
            "phone_number" => "6281234567891",
            "notes" => null,
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Ahmad Fauzi",
            "phone_number" => "6281234567892",
            "notes" =>
                "Cukup perfeksionis, pastikan mid-sole benar-benar bersih sebelum diserahkan.",
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Dewi Lestari",
            "phone_number" => "6281234567893",
            "notes" => null,
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Kadek Arta",
            "phone_number" => "6281234567894",
            "notes" =>
                "Blacklist: Pernah komplain kasar dan menuduh toko merusak lem sepatu padahal sudah lapuk dari awal.",
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Rina Wijaya",
            "phone_number" => "6281234567895",
            "notes" =>
                "Pelanggan baik, sering bawa 3-4 pasang sepatu sekaligus tiap bulan.",
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Eko Prasetyo",
            "phone_number" => "6285175007508",
            "notes" => null,
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Siska Melina",
            "phone_number" => "6281234567897",
            "notes" =>
                "Sering komplain masalah waktu pengerjaan, selalu minta didahulukan meski ambil paket reguler.",
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Doni Setiawan",
            "phone_number" => "6281234567898",
            "notes" => null,
            "status" => true,
        ]);
        Customer::factory()->create([
            "name" => "Putri Utami",
            "phone_number" => "6281234567899",
            "notes" =>
                "Pernah komplain warna suede agak pudar, wajib konfirmasi risiko bahan sebelum cuci.",
            "status" => true,
        ]);

        // Status pengerjaan atau status transaksi
        TransactionStatus::factory()->create(["name" => "Pending"]);
        TransactionStatus::factory()->create(["name" => "Proses"]);
        TransactionStatus::factory()->create(["name" => "Selesai"]);

        // Status pembayaran
        PaymentStatus::factory()->create(["name" => "Belum Lunas"]);
        PaymentStatus::factory()->create(["name" => "Lunas"]);

        // Metode pembayaran ketika lunas
        PaymentMethod::factory()->create(["name" => "Transfer Bank"]);
        PaymentMethod::factory()->create(["name" => "QRIS"]);
        PaymentMethod::factory()->create(["name" => "Cash"]);

        // 5 Transaksi Bulan Lalu (November 2026) - Total: Rp540.000 (> Pengeluaran Rp408.000)
        // Status: 3 Selesai, 2 Proses
        $lastMonthTransactions = [
            // Cabang 1: Pandu
            [
                "invoice_number" => "INV-20261125-0001",
                "customer_id" => 1, // Budi Santoso
                "transaction_date" => "2026-11-25",
                "pickup_date" => "2026-11-27",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 2,
                "total_amount" => 40000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 2, // Yudi
                "description" =>
                    "Transaksi November (lunas QRIS) di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-11-25 10:15:00",
                "updated_at" => "2026-11-27 15:30:00",
            ],
            [
                "invoice_number" => "INV-20261127-0002",
                "customer_id" => 3, // Ahmad Fauzi
                "transaction_date" => "2026-11-27",
                "pickup_date" => "2026-11-30",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 4,
                "total_amount" => 140000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 1, // Mahayana
                "description" =>
                    "Transaksi November (lunas cash) di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-11-27 13:40:00",
                "updated_at" => "2026-11-30 16:20:00",
            ],

            // Cabang 2: Tukad Badung
            [
                "invoice_number" => "INV-20261128-0003",
                "customer_id" => 6, // Rina Wijaya
                "transaction_date" => "2026-11-28",
                "pickup_date" => "2026-12-01",
                "service_id" => 3, // Hard Deep Clean (40000)
                "shoe_count" => 3,
                "total_amount" => 120000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 1, // Transfer Bank
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 3, // Chandra
                "description" =>
                    "Transaksi November (lunas transfer bank) di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-11-28 11:05:00",
                "updated_at" => "2026-12-01 14:50:00",
            ],
            [
                "invoice_number" => "INV-20261129-0004",
                "customer_id" => 7, // Eko Prasetyo
                "transaction_date" => "2026-11-29",
                "pickup_date" => "2026-12-02",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 4,
                "total_amount" => 140000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 2, // Proses
                "user_id" => 4, // Amanda
                "description" =>
                    "Transaksi November (lunas QRIS, masih proses) di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-11-29 15:20:00",
                "updated_at" => "2026-11-30 10:00:00",
            ],
            [
                "invoice_number" => "INV-20261130-0005",
                "customer_id" => 9, // Doni Setiawan
                "transaction_date" => "2026-11-30",
                "pickup_date" => "2026-12-02",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 5,
                "total_amount" => 100000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 2, // Proses
                "user_id" => 4, // Amanda
                "description" =>
                    "Transaksi akhir November (lunas cash, masih proses) di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-11-30 16:45:00",
                "updated_at" => "2026-12-01 09:30:00",
            ],
        ];

        foreach ($lastMonthTransactions as $transaction) {
            Transaction::factory()->create($transaction);
        }

        // 20 Transaksi Bulan Sekarang (Desember 2026) - Total: Rp1.825.000 (> Pengeluaran Rp1.600.000)
        // Status: 16 Selesai, 4 Proses
        $transactions = [
            // Cabang 1: Pandu (10 transaksi)
            [
                "invoice_number" => "INV-20261201-0001",
                "customer_id" => 1, // Budi Santoso
                "transaction_date" => "2026-12-01",
                "pickup_date" => "2026-12-03",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 3,
                "total_amount" => 60000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 2, // Yudi
                "description" => "Lunas bayar pakai QRIS di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-01 09:20:00",
                "updated_at" => "2026-12-03 14:10:00",
            ],
            [
                "invoice_number" => "INV-20261201-0002",
                "customer_id" => 2, // Siti Aminah
                "transaction_date" => "2026-12-01",
                "pickup_date" => "2026-12-04",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 3,
                "total_amount" => 105000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 1, // Mahayana
                "description" => "Lunas bayar tunai di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-01 11:45:00",
                "updated_at" => "2026-12-04 16:00:00",
            ],
            [
                "invoice_number" => "INV-20261202-0003",
                "customer_id" => 3, // Ahmad Fauzi
                "transaction_date" => "2026-12-02",
                "pickup_date" => "2026-12-05",
                "service_id" => 3, // Hard Deep Clean (40000)
                "shoe_count" => 3,
                "total_amount" => 120000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 2, // Yudi
                "description" => "Lunas bayar pakai QRIS dan sudah selesai.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-02 10:05:00",
                "updated_at" => "2026-12-05 13:20:00",
            ],
            [
                "invoice_number" => "INV-20261202-0004",
                "customer_id" => 4, // Dewi Lestari
                "transaction_date" => "2026-12-02",
                "pickup_date" => "2026-12-04",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 4,
                "total_amount" => 75000,
                "discount" => 5000,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 1, // Transfer Bank
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 2, // Proses
                "user_id" => 2, // Yudi
                "description" =>
                    "Lunas transfer bank dengan diskon, masih proses.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-02 14:30:00",
                "updated_at" => "2026-12-03 09:15:00",
            ],
            [
                "invoice_number" => "INV-20261203-0005",
                "customer_id" => 6, // Rina Wijaya
                "transaction_date" => "2026-12-03",
                "pickup_date" => "2026-12-06",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 3,
                "total_amount" => 105000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 2, // Proses
                "user_id" => 1, // Mahayana
                "description" =>
                    "Lunas bayar pakai QRIS, masih proses di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-03 10:50:00",
                "updated_at" => "2026-12-04 11:00:00",
            ],
            [
                "invoice_number" => "INV-20261203-0006",
                "customer_id" => 1, // Budi Santoso
                "transaction_date" => "2026-12-03",
                "pickup_date" => "2026-12-05",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 2,
                "total_amount" => 40000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 2, // Yudi
                "description" => "Lunas tunai di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-03 15:15:00",
                "updated_at" => "2026-12-05 16:40:00",
            ],
            [
                "invoice_number" => "INV-20261204-0007",
                "customer_id" => 8, // Siska Melina
                "transaction_date" => "2026-12-04",
                "pickup_date" => "2026-12-07",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 3,
                "total_amount" => 105000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 1, // Transfer Bank
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 2, // Yudi
                "description" => "Lunas transfer bank di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-04 09:45:00",
                "updated_at" => "2026-12-05 17:10:00",
            ],
            [
                "invoice_number" => "INV-20261204-0008",
                "customer_id" => 2, // Siti Aminah
                "transaction_date" => "2026-12-04",
                "pickup_date" => "2026-12-07",
                "service_id" => 3, // Hard Deep Clean (40000)
                "shoe_count" => 2,
                "total_amount" => 80000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 2, // Yudi
                "description" => "Lunas QRIS di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-04 13:25:00",
                "updated_at" => "2026-12-05 17:45:00",
            ],
            [
                "invoice_number" => "INV-20261205-0009",
                "customer_id" => 6, // Rina Wijaya
                "transaction_date" => "2026-12-05",
                "pickup_date" => "2026-12-07",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 3,
                "total_amount" => 60000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 1, // Mahayana
                "description" => "Lunas bayar pakai QRIS di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-05 10:10:00",
                "updated_at" => "2026-12-05 15:30:00",
            ],
            [
                "invoice_number" => "INV-20261205-0010",
                "customer_id" => 3, // Ahmad Fauzi
                "transaction_date" => "2026-12-05",
                "pickup_date" => "2026-12-08",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 2,
                "total_amount" => 70000,
                "discount" => null,
                "branch_id" => 1, // Pandu
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 2, // Yudi
                "description" => "Lunas tunai di cabang Pandu.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-05 11:30:00",
                "updated_at" => "2026-12-05 18:00:00",
            ],

            // Cabang 2: Tukad Badung (10 transaksi)
            [
                "invoice_number" => "INV-20261201-0011",
                "customer_id" => 5, // Kadek Arta
                "transaction_date" => "2026-12-01",
                "pickup_date" => "2026-12-04",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 3,
                "total_amount" => 105000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 3, // Chandra
                "description" => "Lunas bayar tunai di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-01 10:00:00",
                "updated_at" => "2026-12-04 14:20:00",
            ],
            [
                "invoice_number" => "INV-20261201-0012",
                "customer_id" => 7, // Eko Prasetyo
                "transaction_date" => "2026-12-01",
                "pickup_date" => "2026-12-04",
                "service_id" => 3, // Hard Deep Clean (40000)
                "shoe_count" => 3,
                "total_amount" => 110000,
                "discount" => 10000,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 4, // Amanda
                "description" => "Lunas bayar pakai QRIS dengan diskon.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-01 14:15:00",
                "updated_at" => "2026-12-04 17:05:00",
            ],
            [
                "invoice_number" => "INV-20261202-0013",
                "customer_id" => 8, // Siska Melina
                "transaction_date" => "2026-12-02",
                "pickup_date" => "2026-12-04",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 3,
                "total_amount" => 60000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 1, // Transfer Bank
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 1, // Mahayana
                "description" => "Lunas transfer bank di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-02 09:50:00",
                "updated_at" => "2026-12-04 15:10:00",
            ],
            [
                "invoice_number" => "INV-20261202-0014",
                "customer_id" => 9, // Doni Setiawan
                "transaction_date" => "2026-12-02",
                "pickup_date" => "2026-12-05",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 3,
                "total_amount" => 105000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 3, // Chandra
                "description" => "Lunas tunai di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-02 16:10:00",
                "updated_at" => "2026-12-05 14:00:00",
            ],
            [
                "invoice_number" => "INV-20261203-0015",
                "customer_id" => 10, // Putri Utami
                "transaction_date" => "2026-12-03",
                "pickup_date" => "2026-12-06",
                "service_id" => 3, // Hard Deep Clean (40000)
                "shoe_count" => 3,
                "total_amount" => 120000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 4, // Amanda
                "description" => "Lunas bayar pakai QRIS dan sudah selesai.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-03 11:20:00",
                "updated_at" => "2026-12-05 16:15:00",
            ],
            [
                "invoice_number" => "INV-20261203-0016",
                "customer_id" => 5, // Kadek Arta
                "transaction_date" => "2026-12-03",
                "pickup_date" => "2026-12-05",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 3,
                "total_amount" => 60000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 1, // Transfer Bank
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 3, // Chandra
                "description" => "Lunas transfer bank di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-03 14:40:00",
                "updated_at" => "2026-12-05 15:50:00",
            ],
            [
                "invoice_number" => "INV-20261204-0017",
                "customer_id" => 7, // Eko Prasetyo
                "transaction_date" => "2026-12-04",
                "pickup_date" => "2026-12-07",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 3,
                "total_amount" => 105000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 2, // Proses
                "user_id" => 4, // Amanda
                "description" =>
                    "Lunas pakai QRIS, masih proses di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-04 10:30:00",
                "updated_at" => "2026-12-05 09:00:00",
            ],
            [
                "invoice_number" => "INV-20261204-0018",
                "customer_id" => 9, // Doni Setiawan
                "transaction_date" => "2026-12-04",
                "pickup_date" => "2026-12-06",
                "service_id" => 1, // Regular Clean (20000)
                "shoe_count" => 2,
                "total_amount" => 40000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 3, // Chandra
                "description" => "Lunas tunai di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-04 15:55:00",
                "updated_at" => "2026-12-05 17:30:00",
            ],
            [
                "invoice_number" => "INV-20261205-0019",
                "customer_id" => 10, // Putri Utami
                "transaction_date" => "2026-12-05",
                "pickup_date" => "2026-12-08",
                "service_id" => 2, // Deep Clean (35000)
                "shoe_count" => 3,
                "total_amount" => 105000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 3, // Cash
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 2, // Proses
                "user_id" => 4, // Amanda
                "description" => "Lunas tunai, masih proses di Tukad Badung.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-05 12:15:00",
                "updated_at" => "2026-12-05 14:45:00",
            ],
            [
                "invoice_number" => "INV-20261205-0020",
                "customer_id" => 6, // Rina Wijaya
                "transaction_date" => "2026-12-05",
                "pickup_date" => "2026-12-08",
                "service_id" => 3, // Hard Deep Clean (40000)
                "shoe_count" => 3,
                "total_amount" => 120000,
                "discount" => null,
                "branch_id" => 2, // Tukad Badung
                "payment_method_id" => 2, // QRIS
                "payment_status_id" => 2, // Lunas
                "transaction_status_id" => 3, // Selesai
                "user_id" => 1, // Mahayana
                "description" => "Lunas bayar pakai QRIS dan sudah selesai.",
                "image_before" => null,
                "image_after" => null,
                "created_at" => "2026-12-05 13:50:00",
                "updated_at" => "2026-12-05 18:30:00",
            ],
        ];

        foreach ($transactions as $transaction) {
            Transaction::factory()->create($transaction);
        }

        // Data pengeluaran
        Expense::factory()->create([
            "expense_date" => "2026-12-02",
            "description" =>
                "Tagihan listrik dan air cabang Pandu bulan Desember",
            "expense_category_id" => 1, // Listrik dan Air
            "amount" => 250000,
            "user_id" => 2, // Yudi (Admin Pandu)
            "branch_id" => 1, // Cabang Pandu
            "image" => null,
        ]);

        Expense::factory()->create([
            "expense_date" => "2026-12-02",
            "description" =>
                "Tagihan listrik dan air cabang Tukad Badung bulan Desember",
            "expense_category_id" => 1, // Air & Listrik
            "amount" => 1350000,
            "user_id" => 3, // Chandra (Admin Tukad Badung)
            "branch_id" => 2, // Cabang Tukad Badung
            "image" => null,
        ]);

        Expense::factory()->create([
            "expense_date" => "2026-11-30",
            "description" =>
                "Pengadaan plastik pelindung sepatu, dan stiker label.",
            "expense_category_id" => 7, // Administrasi
            "amount" => 75000,
            "user_id" => 4, // Amanda (Admin Tukad Badung)
            "branch_id" => 2, // Tukad Badung
            "image" => null,
        ]);

        Expense::factory()->create([
            "expense_date" => "2026-11-28",
            "description" => "Pembayaran internet bulanan cabang Tukad Badung.",
            "expense_category_id" => 3, // Internet
            "amount" => 333000,
            "user_id" => 1, // Mahayana (Owner)
            "branch_id" => 2, // Tukad Badung
            "image" => null,
        ]);
    }
}
