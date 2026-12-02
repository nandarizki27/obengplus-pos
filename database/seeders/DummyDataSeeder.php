<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data dummy Obeng Plus POS (toko car audio) untuk demo, pengujian, dan dokumentasi.
 * Mencakup seluruh tabel: users, categories, products, suppliers, purchases,
 * purchase_items, sales, sale_items, expenses, stock_movements.
 *
 * Jalankan pada database KOSONG:
 *   php artisan migrate:fresh --seed --seeder=DummyDataSeeder
 *
 * Login demo (password semua akun: password)
 *   admin@obengplus.test  (admin)
 *   kasir1@obengplus.test (kasir)
 *   kasir2@obengplus.test (kasir)
 *   kasir3@obengplus.test (kasir, nonaktif)
 */
class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026); // hasil selalu sama setiap dijalankan
        $now = now();
        $today = Carbon::today();

        DB::transaction(function () use ($now, $today) {
            // ---------- USERS ----------
            $pw = Hash::make('password');
            $users = [
                ['Nanda Rizki Ramadhan', 'admin@obengplus.test', 'admin', 1],
                ['Sari Kasir', 'kasir1@obengplus.test', 'kasir', 1],
                ['Dimas Pratama', 'kasir2@obengplus.test', 'kasir', 1],
                ['Budi Santoso', 'kasir3@obengplus.test', 'kasir', 0],
            ];
            foreach ($users as $u) {
                DB::table('users')->insert([
                    'name' => $u[0], 'email' => $u[1], 'role' => $u[2], 'is_active' => $u[3],
                    'email_verified_at' => $now, 'password' => $pw, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            $adminId = 1;
            $kasirIds = [2, 3];

            // ---------- JASA ----------
            foreach ([
                ['Jasa Pasang Head Unit', 'Pasang head unit/monitor, termasuk kabel pengait', 150000],
                ['Jasa Pasang Speaker', 'Per titik speaker', 75000],
                ['Jasa Pasang Subwoofer & Power', 'Termasuk perapian kabel', 200000],
                ['Jasa Pasang Lampu', 'Lampu utama/kabut', 100000],
                ['Jasa Pasang Kamera Mundur', null, 125000],
            ] as $svc) {
                DB::table('services')->insert([
                    'name' => $svc[0], 'description' => $svc[1], 'price' => $svc[2], 'is_active' => 1,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }

            // ---------- CATEGORIES ----------
            $cats = [
                ['Head Unit & Monitor', 'Head unit, monitor, dan layar audio mobil', 1],
                ['Speaker & Subwoofer', 'Speaker, tweeter, subwoofer, dan power', 1],
                ['Lampu Mobil', 'Lampu utama, kabut, sein, dan interior', 1],
                ['Aksesoris Interior', 'Sarung jok, karpet, dan perlengkapan kabin', 1],
                ['Kelistrikan', 'Aki, klakson, kabel, dan sekering', 1],
                ['Perawatan Mobil', 'Pembersih, wax, dan perawatan bodi', 0],
            ];
            foreach ($cats as $c) {
                DB::table('categories')->insert([
                    'name' => $c[0], 'description' => $c[1], 'is_active' => $c[2], 'created_at' => $now, 'updated_at' => $now,
                ]);
            }

            // ---------- PRODUCTS ----------
            // [kategori, sku, nama, merek, kendaraan, harga beli, harga jual, stok akhir, stok minimum, aktif]
            $products = [
                [1, 'AUD-001', 'Head Unit Android 9 inch 2/32GB', 'Pioneer', 'Universal 2DIN', 1250000, 1650000, 6, 3, 1],
                [1, 'AUD-002', 'Head Unit Android 10 inch 4/64GB', 'Kenwood', 'Universal 2DIN', 1850000, 2400000, 4, 3, 1],
                [1, 'AUD-003', 'Kamera Mundur HD Night Vision', 'Alpine', 'Universal', 85000, 140000, 18, 6, 1],
                [2, 'SPK-001', 'Speaker Coaxial 6.5 inch', 'JBL', 'Universal', 210000, 310000, 14, 5, 1],
                [2, 'SPK-002', 'Speaker Split 2 Way 6.5 inch', 'Hertz', 'Universal', 650000, 890000, 7, 3, 1],
                [2, 'SPK-003', 'Subwoofer Aktif Kolong 8 inch', 'Pioneer', 'Universal', 780000, 1050000, 5, 3, 1],
                [2, 'SPK-004', 'Power Amplifier 4 Channel', 'Kenwood', 'Universal', 720000, 980000, 8, 3, 1],
                [3, 'LMP-001', 'Lampu LED Headlight H4 6000K', 'Philips', 'Avanza, Xenia, Jazz', 185000, 265000, 24, 8, 1],
                [3, 'LMP-002', 'Lampu Kabut Fog Lamp Universal', 'Osram', 'Universal', 120000, 175000, 5, 8, 1],
                [3, 'LMP-003', 'Bohlam Sein LED Amber T20', 'Hella', 'Universal', 22000, 38000, 55, 20, 1],
                [3, 'LMP-004', 'Lampu Plafon LED Interior Set', 'Philips', 'Universal', 45000, 75000, 20, 8, 1],
                [4, 'INT-001', 'Sarung Jok Kulit Sintetis Set Full', 'Mobilku', 'Avanza, Ertiga', 780000, 1150000, 4, 4, 1],
                [4, 'INT-002', 'Karpet Dasar Karet 3 Baris', 'Lasfit', 'Innova Reborn', 340000, 495000, 11, 5, 1],
                [4, 'INT-003', 'Cover Setir Kulit Universal', 'Momo', 'Universal', 60000, 110000, 16, 6, 1],
                [5, 'ELK-001', 'Aki Kering 45Ah NS60', 'GS Astra', 'Universal', 720000, 895000, 9, 4, 1],
                [5, 'ELK-002', 'Klakson Keong Twin Tone 12V', 'Denso', 'Universal', 85000, 135000, 2, 6, 1],
                [5, 'ELK-003', 'Kabel Power Audio 8 Gauge (5 m)', 'Kicker', 'Universal', 120000, 185000, 12, 5, 1],
                [6, 'CLN-001', 'Wax Poles Body Mobil 500ml', 'Meguiars', 'Universal', 68000, 105000, 30, 10, 1],
                [6, 'CLN-002', 'Kanebo Microfiber Premium 40x40', 'Sonax', 'Universal', 18000, 32000, 40, 15, 1],
                [4, 'INT-004', 'Karpet Dasar Karet 2 Baris (Lama)', 'Lasfit', 'Avanza Lama', 280000, 390000, 0, 3, 0],
            ];
            $stockNow = [];
            $productRows = [];
            foreach ($products as $i => $p) {
                $productRows[$i + 1] = ['cat' => $p[0], 'sku' => $p[1], 'name' => $p[2], 'brand' => $p[3], 'veh' => $p[4],
                    'cost' => $p[5], 'price' => $p[6], 'final' => $p[7], 'min' => $p[8], 'active' => $p[9]];
                $stockNow[$i + 1] = 0;
            }
            $activeIds = array_keys(array_filter($productRows, fn ($p) => $p['active']));

            foreach ($productRows as $pid => $p) {
                DB::table('products')->insert([
                    'id' => $pid, 'category_id' => $p['cat'], 'sku' => $p['sku'], 'name' => $p['name'], 'brand' => $p['brand'],
                    'compatible_vehicle' => $p['veh'], 'purchase_price' => $p['cost'], 'selling_price' => $p['price'],
                    'stock' => 0, 'minimum_stock' => $p['min'],
                    'description' => 'Produk berkualitas untuk kebutuhan audio dan kendaraan Anda.',
                    'image' => null, 'is_active' => $p['active'], 'created_at' => $now, 'updated_at' => $now,
                ]);
            }

            // ---------- SUPPLIERS ----------
            $suppliers = [
                ['Hendra Wijaya', 'PT Sinar Otomotif', '081234567801', 'hendra@sinarotomotif.test', 'Jl. Pemuda No. 12, Semarang', 1],
                ['Dewi Lestari', 'CV Maju Jaya Auto', '081298765402', 'dewi@majujaya.test', 'Jl. Gajah Mada No. 45, Semarang', 1],
                ['Agus Prasetyo', 'UD Prima Audio', '082112345603', null, 'Jl. Veteran No. 8, Pemalang', 1],
                ['Rina Kusuma', 'PT Cahaya Elektrik', '085712345604', 'rina@cahayaelektrik.test', 'Jl. Pandanaran No. 20, Semarang', 0],
            ];
            foreach ($suppliers as $s) {
                DB::table('suppliers')->insert([
                    'name' => $s[0], 'company_name' => $s[1], 'phone' => $s[2], 'email' => $s[3], 'address' => $s[4],
                    'notes' => null, 'is_active' => $s[5], 'created_at' => $now, 'updated_at' => $now,
                ]);
            }

            // ---------- PEMBELIAN ----------
            $purchaseDefs = [
                [45, 1, 'received', [1 => 6, 2 => 4, 3 => 12]],
                [38, 3, 'received', [4 => 10, 5 => 6, 6 => 4, 7 => 6]],
                [30, 2, 'received', [8 => 20, 9 => 8, 10 => 40, 11 => 15]],
                [21, 4, 'received', [15 => 8, 16 => 8, 17 => 10]],
                [12, 1, 'received', [12 => 5, 13 => 8, 14 => 10, 18 => 24, 19 => 30]],
                [3, 3, 'draft', [1 => 3, 4 => 6, 7 => 4]],
            ];
            $received = array_fill_keys(array_keys($productRows), 0);
            foreach ($purchaseDefs as $n => [$daysAgo, $supplierId, $status, $lines]) {
                $date = $today->copy()->subDays($daysAgo);
                $total = 0; $items = [];
                foreach ($lines as $pid => $qty) {
                    $price = $productRows[$pid]['cost'];
                    $items[] = [$pid, $qty, $price, $qty * $price];
                    $total += $qty * $price;
                }
                $purchaseId = DB::table('purchases')->insertGetId([
                    'purchase_number' => 'PB-' . $date->format('Ymd') . '-' . sprintf('%04d', $n + 1),
                    'supplier_id' => $supplierId, 'user_id' => $adminId, 'purchase_date' => $date->toDateString(),
                    'total' => $total, 'status' => $status,
                    'received_at' => $status === 'received' ? $date->copy()->setTime(14, 0) : null,
                    'notes' => $status === 'draft' ? 'Pesanan menunggu konfirmasi supplier' : null,
                    'created_at' => $date->copy()->setTime(10, 0), 'updated_at' => $date->copy()->setTime(14, 0),
                ]);
                foreach ($items as [$pid, $qty, $price, $sub]) {
                    DB::table('purchase_items')->insert([
                        'purchase_id' => $purchaseId, 'product_id' => $pid, 'quantity' => $qty,
                        'unit_price' => $price, 'subtotal' => $sub,
                        'created_at' => $date->copy()->setTime(10, 0), 'updated_at' => $date->copy()->setTime(10, 0),
                    ]);
                    if ($status === 'received') {
                        $received[$pid] += $qty;
                    }
                }
            }

            // ---------- PENJUALAN ----------
            $customers = [
                ['Budi Santoso', '081234567890'], ['Siti Aminah', '082145678901'], ['Rudi Hartono', '085612345678'],
                ['Ahmad Fauzi', '081377788899'], ['Dewi Anggraini', '087812345670'], ['Bengkel Maju Motor', '081911122233'],
            ];
            $sold = array_fill_keys(array_keys($productRows), 0);
            $saleCount = 36;
            for ($n = 1; $n <= $saleCount; $n++) {
                $daysAgo = (int) floor(($saleCount - $n) * 29 / ($saleCount - 1));
                $date = $today->copy()->subDays($daysAgo)->setTime(9 + ($n * 7) % 10, ($n * 13) % 60);
                $lineCount = 1 + $n % 3;
                $picked = [];
                while (count($picked) < $lineCount) {
                    $picked[$activeIds[mt_rand(0, count($activeIds) - 1)]] = true;
                }
                $items = []; $subtotal = 0;
                foreach (array_keys($picked) as $pid) {
                    $qty = self::productQty($pid, $n);
                    $items[] = [$pid, $qty, $productRows[$pid]['price'], $productRows[$pid]['cost'], $qty * $productRows[$pid]['price']];
                    $subtotal += $qty * $productRows[$pid]['price'];
                    $sold[$pid] += $qty;
                }
                $discount = ($subtotal >= 500000 && $n % 4 === 0) ? 5000 * mt_rand(2, 10) : 0;
                $total = $subtotal - $discount;
                $method = ['cash', 'cash', 'transfer', 'qris'][$n % 4];
                $paid = $method === 'cash' ? (int) (ceil($total / 50000) * 50000) : $total;
                $customer = $n % 5 === 0 ? [null, null] : $customers[$n % count($customers)];
                $saleId = DB::table('sales')->insertGetId([
                    'invoice_number' => 'INV-' . $date->format('YmdHis') . '-' . sprintf('%04d', $n),
                    'user_id' => $kasirIds[$n % 2], 'total' => $total, 'paid_amount' => $paid, 'change_amount' => $paid - $total,
                    'payment_method' => $method, 'sale_date' => $date,
                    'notes' => $n % 7 === 0 ? 'Pemasangan dilakukan di toko' : null,
                    'customer_name' => $customer[0], 'customer_phone' => $customer[1], 'discount' => $discount,
                    'created_at' => $date, 'updated_at' => $date,
                ]);
                foreach ($items as [$pid, $qty, $price, $cost, $sub]) {
                    DB::table('sale_items')->insert([
                        'sale_id' => $saleId, 'product_id' => $pid, 'quantity' => $qty, 'unit_price' => $price,
                        'unit_cost' => $cost, 'subtotal' => $sub, 'created_at' => $date, 'updated_at' => $date,
                    ]);
                }
            }

            // ---------- PENYESUAIAN STOK MANUAL ----------
            $adjustments = [
                [27, 15, 'keluar', 1, 'Barang rusak saat pemasangan'],
                [14, 10, 'masuk', 2, 'Koreksi hasil stok opname'],
                [8, 16, 'keluar', 1, 'Dipakai untuk demo di etalase'],
                [4, 3, 'masuk', 5, 'Retur dari pelanggan'],
            ];
            $adjNet = array_fill_keys(array_keys($productRows), 0);
            foreach ($adjustments as [$daysAgo, $pid, $type, $qty, $note]) {
                $adjNet[$pid] += $type === 'masuk' ? $qty : -$qty;
            }

            // Stok awal dihitung mundur agar stok akhir sesuai target dan tidak pernah negatif
            foreach ($productRows as $pid => $p) {
                $initial = $p['final'] - $received[$pid] + $sold[$pid] - $adjNet[$pid];
                $stockNow[$pid] = max(0, $initial);
                if ($initial < 0) {
                    $productRows[$pid]['final'] = $p['final'] - $initial; // naikkan stok akhir bila perlu
                }
            }
            foreach ($productRows as $pid => $p) {
                DB::table('products')->where('id', $pid)->update(['stock' => $p['final']]);
            }
            // Penyesuaian dicatat berurutan; stock_before/after dihitung maju dari stok sebelum penyesuaian terakhir
            $running = [];
            foreach ($productRows as $pid => $p) {
                $running[$pid] = $p['final'] - $adjNet[$pid];
            }
            usort($adjustments, fn ($a, $b) => $b[0] <=> $a[0]);
            foreach ($adjustments as $k => [$daysAgo, $pid, $type, $qty, $note]) {
                $before = $running[$pid];
                $after = $type === 'masuk' ? $before + $qty : $before - $qty;
                $running[$pid] = $after;
                $at = $today->copy()->subDays($daysAgo)->setTime(16, 30);
                DB::table('stock_movements')->insert([
                    'product_id' => $pid, 'user_id' => $adminId, 'type' => $type, 'quantity' => $qty,
                    'stock_before' => $before, 'stock_after' => $after, 'source' => 'manual',
                    'reference' => 'MAN-' . $at->format('YmdHis'), 'notes' => $note,
                    'created_at' => $at, 'updated_at' => $at,
                ]);
            }

            // ---------- PENGELUARAN ----------
            $expenses = [
                [28, 'Listrik', 'Tagihan listrik toko bulan lalu', 850000, 'transfer'],
                [28, 'Internet', 'Langganan internet toko', 350000, 'transfer'],
                [26, 'Gaji', 'Gaji karyawan kasir', 3500000, 'transfer'],
                [24, 'Perlengkapan Toko', 'Kertas nota dan alat tulis', 185000, 'cash'],
                [20, 'Transportasi', 'Ongkos kirim barang dari supplier', 120000, 'cash'],
                [17, 'Air', 'Tagihan air', 95000, 'cash'],
                [15, 'Perawatan', 'Servis AC dan kebersihan ruko', 250000, 'cash'],
                [11, 'Lainnya', 'Konsumsi pelanggan dan tamu', 75000, 'cash'],
                [9, 'Perlengkapan Toko', 'Rak etalase tambahan', 650000, 'qris'],
                [6, 'Transportasi', 'Bensin pengantaran barang', 100000, 'cash'],
                [2, 'Listrik', 'Token listrik tambahan', 200000, 'qris'],
            ];
            foreach ($expenses as $n => [$daysAgo, $cat, $desc, $amount, $method]) {
                $date = $today->copy()->subDays($daysAgo);
                DB::table('expenses')->insert([
                    'user_id' => $adminId, 'expense_number' => 'EXP-' . $date->format('Ymd') . '-' . sprintf('%03d', $n + 1),
                    'category' => $cat, 'description' => $desc, 'amount' => $amount, 'expense_date' => $date->toDateString(),
                    'payment_method' => $method, 'notes' => null,
                    'created_at' => $date->copy()->setTime(11, 0), 'updated_at' => $date->copy()->setTime(11, 0),
                ]);
            }
        });
    }

    /** Jumlah beli deterministik per produk (barang mahal 1 unit, barang murah boleh lebih). */
    private static function productQty(int $productId, int $n): int
    {
        $cheap = [3, 10, 11, 14, 18, 19];

        return in_array($productId, $cheap, true) ? 1 + ($n + $productId) % 3 : 1 + (($n + $productId) % 5 === 0 ? 1 : 0);
    }
}
