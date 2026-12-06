<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data dummy POS Rahayu Gemilang Sejahtera (distributor alat kebersihan rumah sakit) untuk demo, pengujian, dan dokumentasi.
 * Mencakup seluruh tabel: users, categories, products, suppliers, purchases,
 * purchase_items, sales, sale_items, expenses, stock_movements.
 *
 * Jalankan pada database KOSONG:
 *   php artisan migrate:fresh --seed --seeder=DummyDataSeeder
 *
 * Login demo (password semua akun: password)
 *   admin@rgs.test  (admin)
 *   kasir1@rgs.test (kasir)
 *   kasir2@rgs.test (kasir)
 *   kasir3@rgs.test (kasir, nonaktif)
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
                ['Nanda Rizki Ramadhan', 'admin@rgs.test', 'admin', 1],
                ['Sari Kasir', 'kasir1@rgs.test', 'kasir', 1],
                ['Dimas Pratama', 'kasir2@rgs.test', 'kasir', 1],
                ['Budi Santoso', 'kasir3@rgs.test', 'kasir', 0],
            ];
            foreach ($users as $u) {
                DB::table('users')->insert([
                    'name' => $u[0], 'email' => $u[1], 'role' => $u[2], 'is_active' => $u[3],
                    'email_verified_at' => $now, 'password' => $pw, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            $adminId = 1;
            $kasirIds = [2, 3];

            // ---------- CATEGORIES ----------
            $cats = [
                ['Disinfektan & Antiseptik', 'Disinfektan, antiseptik, alkohol, dan hand sanitizer', 1],
                ['Pembersih Lantai & Permukaan', 'Pembersih lantai, kaca, toilet, dan permukaan', 1],
                ['Peralatan Pel & Sapu', 'Mop, kain pel, sapu, dan troli cleaning service', 1],
                ['Perlengkapan Sanitasi', 'Tisu, paper towel, dan sabun cuci tangan', 1],
                ['APD & Sarung Tangan', 'Masker, sarung tangan, dan apron sekali pakai', 1],
                ['Pengelolaan Limbah', 'Kantong sampah medis, tempat sampah, dan safety box', 1],
            ];
            foreach ($cats as $c) {
                DB::table('categories')->insert([
                    'name' => $c[0], 'description' => $c[1], 'is_active' => $c[2], 'created_at' => $now, 'updated_at' => $now,
                ]);
            }

            // ---------- PRODUCTS ----------
            // [kategori, sku, nama, merek, kemasan, harga beli, harga jual, stok akhir, stok minimum, aktif]
            $products = [
                [1, 'DIS-001', 'Disinfektan Hospital Grade 5 L', 'Wipol Pro', 'Jerigen 5 L', 95000, 135000, 24, 8, 1],
                [1, 'DIS-002', 'Antiseptik Chlorhexidine 4% 1 L', 'Hibiscrub', 'Botol 1 L', 110000, 155000, 18, 6, 1],
                [1, 'DIS-003', 'Hand Sanitizer Gel 500 ml', 'Dettol', 'Botol pump 500 ml', 32000, 52000, 60, 20, 1],
                [1, 'DIS-004', 'Cairan Alkohol 70% 5 L', 'OneMed', 'Jerigen 5 L', 120000, 170000, 14, 6, 1],
                [2, 'LNT-001', 'Pembersih Lantai Antibakteri 5 L', 'SOS', 'Jerigen 5 L', 58000, 89000, 30, 10, 1],
                [2, 'LNT-002', 'Pembersih Kaca & Permukaan 1 L', 'Mr Muscle', 'Botol 1 L', 24000, 39000, 36, 12, 1],
                [2, 'LNT-003', 'Pembersih Toilet 1 L', 'Harpic', 'Botol 1 L', 21000, 35000, 40, 12, 1],
                [3, 'PEL-001', 'Mop Microfiber Set + Ember Peras', 'Kleenco', 'Set', 185000, 265000, 12, 5, 1],
                [3, 'PEL-002', 'Kain Pel Microfiber 40 cm (Refill)', 'Kleenco', 'Pcs', 28000, 45000, 45, 15, 1],
                [3, 'PEL-003', 'Sapu Lantai Nylon Gagang Panjang', 'Lion Star', 'Pcs', 22000, 38000, 28, 10, 1],
                [3, 'PEL-004', 'Troli Cleaning Service 2 Ember', 'Kleenco', 'Unit', 1250000, 1650000, 4, 2, 1],
                [4, 'SAN-001', 'Tisu Toilet Jumbo Roll Isi 12', 'Nice', 'Karton', 68000, 98000, 22, 8, 1],
                [4, 'SAN-002', 'Sabun Cuci Tangan Antiseptik 5 L', 'Lifebuoy', 'Jerigen 5 L', 85000, 125000, 3, 6, 1],
                [4, 'SAN-003', 'Paper Towel Interfold Isi 20', 'Paseo', 'Karton', 74000, 110000, 16, 6, 1],
                [5, 'APD-001', 'Masker Medis 3 Ply (Box 50)', 'Sensi', 'Box 50 pcs', 24000, 38000, 80, 30, 1],
                [5, 'APD-002', 'Sarung Tangan Nitrile M (Box 100)', 'Sensi', 'Box 100 pcs', 62000, 92000, 50, 20, 1],
                [5, 'APD-003', 'Apron Plastik Sekali Pakai (Isi 100)', 'OneMed', 'Pak', 48000, 75000, 2, 6, 1],
                [6, 'LMB-001', 'Kantong Sampah Medis Kuning 60x80 (Isi 50)', 'Medibag', 'Pak', 42000, 68000, 35, 12, 1],
                [6, 'LMB-002', 'Tempat Sampah Injak 50 L', 'Lion Star', 'Unit', 145000, 215000, 10, 4, 1],
                [6, 'LMB-003', 'Safety Box Limbah Tajam 5 L (Lama)', 'OneMed', 'Pcs', 9000, 15000, 0, 10, 0],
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
                    'description' => 'Produk berkualitas untuk kebutuhan kebersihan fasilitas kesehatan.',
                    'image' => null, 'is_active' => $p['active'], 'created_at' => $now, 'updated_at' => $now,
                ]);
            }

            // ---------- SUPPLIERS ----------
            $suppliers = [
                ['Hendra Wijaya', 'PT Medika Sanitasi Nusantara', '081234567801', 'hendra@medikasanitasi.test', 'Jl. Raya Industri No. 12, Jakarta Timur', 1],
                ['Dewi Lestari', 'CV Bersih Sehat Abadi', '081298765402', 'dewi@bersihsehat.test', 'Jl. Gajah Mada No. 45, Semarang', 1],
                ['Agus Prasetyo', 'UD Prima Kimia', '082112345603', null, 'Jl. Rungkut Industri No. 8, Surabaya', 1],
                ['Rina Kusuma', 'PT Alkes Mitra Utama', '085712345604', 'rina@alkesmitra.test', 'Jl. Pandanaran No. 20, Semarang', 0],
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
                ['RS Sehat Sentosa', '081234567890'], ['Klinik Pratama Medika', '082145678901'], ['RSIA Kasih Bunda', '085612345678'],
                ['Lab Klinik Husada', '081377788899'], ['Apotek Sehat Farma', '087812345670'], ['Puskesmas Mekar Jaya', '081911122233'],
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
                    'notes' => $n % 7 === 0 ? 'Pengiriman ke lokasi pelanggan' : null,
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
                [27, 15, 'keluar', 1, 'Kemasan bocor saat penyimpanan'],
                [14, 10, 'masuk', 2, 'Koreksi hasil stok opname'],
                [8, 16, 'keluar', 1, 'Dipakai sebagai sampel untuk calon pelanggan'],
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
                [28, 'Listrik', 'Tagihan listrik kantor dan gudang bulan lalu', 850000, 'transfer'],
                [28, 'Internet', 'Langganan internet kantor', 350000, 'transfer'],
                [26, 'Gaji', 'Gaji karyawan', 3500000, 'transfer'],
                [24, 'Perlengkapan Toko', 'Kertas nota dan alat tulis', 185000, 'cash'],
                [20, 'Transportasi', 'Ongkos kirim barang dari supplier', 120000, 'cash'],
                [17, 'Air', 'Tagihan air', 95000, 'cash'],
                [15, 'Perawatan', 'Servis AC dan kebersihan kantor', 250000, 'cash'],
                [11, 'Lainnya', 'Konsumsi tamu dan pelanggan', 75000, 'cash'],
                [9, 'Perlengkapan Toko', 'Rak gudang tambahan', 650000, 'qris'],
                [6, 'Transportasi', 'Bensin pengiriman barang ke rumah sakit', 100000, 'cash'],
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
        $cheap = [3, 6, 7, 9, 10, 15, 16, 18];

        return in_array($productId, $cheap, true) ? 1 + ($n + $productId) % 3 : 1 + (($n + $productId) % 5 === 0 ? 1 : 0);
    }
}
