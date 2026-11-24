# Obeng Plus — Aplikasi Android

Pembungkus Android (Capacitor) untuk web Laravel Obeng Plus. Aplikasi memuat web dari **alamat server yang diisi saat pertama dibuka** (bisa diganti lewat tautan "Ganti alamat server" di halaman login).

## Syarat wajib: server harus terjangkau dari HP
Laravel yang hanya jalan di `localhost` komputer **tidak bisa dibuka dari HP**. Pilih salah satu:
1. **Jaringan toko (Wi-Fi sama)**: jalankan `php artisan serve --host=0.0.0.0 --port=8000` di komputer toko, lalu isi `http://IP-KOMPUTER:8000` (mis. `http://192.168.1.10:8000`). Komputer harus menyala saat toko buka.
2. **Hosting online (disarankan)**: VPS/shared hosting dengan HTTPS, isi `https://domain-anda.com`. Bisa dipakai dari mana saja dan HTTPS dibutuhkan agar service worker offline aktif.

## Build APK
**Tanpa install apa pun (GitHub Actions):** buka tab *Actions* → *Build APK Android* → *Run workflow* → unduh artifact `obengplus-apk` (`app-debug.apk`).

**Lokal:** butuh Node 20, JDK 17, Android SDK.
```
cd mobile
npm install
npx cap sync android
cd android && ./gradlew assembleDebug
# hasil: android/app/build/outputs/apk/debug/app-debug.apk
```
Pasang APK di HP (izinkan "install dari sumber tidak dikenal"). Tanpa Play Store, APK debug ini sudah cukup untuk pemakaian internal. Untuk rilis bertanda tangan sendiri gunakan `./gradlew assembleRelease` + keystore Anda.

## Fitur
- **Scan barcode**: tombol "Scan Barcode" di halaman Kasir (kamera). Kode dicocokkan dengan **SKU** produk.
- **Printer thermal Bluetooth**: tombol "Cetak Bluetooth" di detail transaksi, kertas 58mm. Printer sekali dipilih lalu diingat. **Hanya printer Bluetooth LE** (service umum 18F0 / E781 / 4953). Printer klasik SPP (sebagian besar printer murah) **tidak** didukung plugin ini; cek di spesifikasi atau uji dulu.
- **Mode offline (terbatas)**: halaman Kasir di-cache setelah dibuka sekali saat online. Saat offline, transaksi disimpan di HP dan dikirim otomatis begitu online. Batasan: daftar produk/stok yang tampil adalah yang terakhir dimuat, stok bisa tidak akurat, struk baru dapat dicetak setelah transaksi terkirim, dan sesi login harus masih aktif.
