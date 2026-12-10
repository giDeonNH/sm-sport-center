# SM Sport Center — Sistem Reservasi Lapangan Olahraga

Aplikasi web manajemen reservasi lapangan olahraga (Futsal, Badminton, dan Mini Soccer) berbasis **Laravel 10** dan **Tailwind CSS** dengan pemisahan peran **Admin** dan **Pelanggan**, papan jadwal real-time, proteksi anti *double-booking*, serta laporan pendapatan dan cetak kwitansi.

## Fitur Utama

- **Papan Cek Jadwal Real-Time:** Menampilkan ketersediaan slot jam operasional (`08:00`–`22:00`) per lapangan dengan indikator *Tersedia*, *Sudah Dipesan*, *Perawatan (Maintenance)*, dan *Waktu Terlewat*, serta klik langsung menuju formulir pemesanan.
- **Reservasi Anti *Double-Booking*:** Validasi jam bulat, jam operasional, penolakan waktu lampau, serta transaksi database (`DB::transaction`) dengan *pessimistic locking* (`lockForUpdate`) untuk mencegah bentrok jadwal.
- **Role-Based Access Control (Admin & Pelanggan):**
  - **Pelanggan:** Mendaftar akun, memesan lapangan, memantau riwayat reservasi pribadi, membatalkan pesanan yang belum lunas, dan memperbarui profil.
  - **Admin:** Mengelola data master lapangan (`Tersedia` / `Maintenance`), memverifikasi status reservasi & pembayaran (`Belum Bayar` / `Lunas` / `Dibatalkan`), memantau KPI pendapatan, serta mencetak kwitansi transaksi.
- **Laporan Pendapatan & Kwitansi:** Rekapitulasi omzet lunas, jumlah reservasi aktif, lapangan terfavorit berdasarkan rentang tanggal, serta tampilan cetak kwitansi siap print/PDF.

## Tech Stack

- **Backend:** PHP 8.1+, Laravel 10
- **Frontend:** Blade Templates, Tailwind CSS, SweetAlert2, Vite
- **Database:** MySQL (Operasional) & SQLite `:memory:` (Automated Testing)

## Instalasi Lokal

1. Clone repositori dan masuk ke direktori proyek:
   ```bash
   git clone [https://github.com/giDeonNH/sm-sport-center.git](https://github.com/giDeonNH/sm-sport-center.git)
   cd sm-sport-center
   ```

2. Instal dependensi PHP dan frontend:
   ```bash
   composer install
   npm install && npm run build
   ```

3. Salin file konfigurasi `.env` dan sesuaikan pengaturan database MySQL:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Jalankan migrasi dan seeder akun demo:
   ```bash
   php artisan migrate --seed
   ```

5. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```

## Akun Demo

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@smsport.test` | `password123` |
| **Pelanggan** | `pelanggan@smsport.test` | `password123` |

## Pengujian Otomatis

Seluruh pengujian otomatis dijalankan menggunakan database SQLite `:memory:` tanpa menyentuh database utama:

```bash
php artisan test
```