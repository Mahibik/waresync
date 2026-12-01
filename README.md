# WARESYNC – Sistem Inventory (Laravel 13, Blade)

Salin isi folder ini ke proyek Laravel 13 yang baru (gabungkan dengan folder yang sama).

1. Hapus route `/` bawaan di `routes/web.php` jika ada (file ini sudah menimpanya).
2. Atur database di `.env`, lalu:

   ```bash
   php artisan migrate:fresh --seed
   php artisan serve
   ```

Akun demo (kata sandi `demo`): `admin@waresync.id` dan `staff@waresync.id`.

## Fitur
- Login/logout, peran Admin dan Staff (dibatasi di route dan menu).
- Master data: tambah, ubah, hapus Kategori, Satuan, Barang (Admin).
- Transaksi barang masuk/keluar dengan konfirmasi, penolakan stok kurang, stok terhitung otomatis.
- Dashboard (KPI, grafik pergerakan, komposisi kategori, peringatan stok).
- Laporan: stok per barang dan mutasi per periode, filter, ekspor CSV (semua pengguna).
- Manajemen pengguna: tambah, ubah peran/kata sandi, hapus (Admin).

## Catatan
- Migrasi menambah kolom `role` ke tabel `users` (sesuaikan `after('password')` jika perlu).
- Jumlah stok hanya berubah lewat transaksi, bukan lewat edit barang.
- Belum ada: Supplier, Lokasi rak, Import, status persetujuan transaksi, barcode, pengujian otomatis.

## Halaman autentikasi (Login / Register)
- Tampilan: layout dua kolom 60:40 dengan ilustrasi gudang isometrik (`public/img/auth-illustration.svg`), logo Storage Grid (`public/brand/`), komponen `<x-logo>`.
- Pendaftaran mandiri (`/daftar`) **mati secara default** karena PRD menetapkan akun dikelola Admin. Untuk menyalakan: tambahkan `WARESYNC_REGISTRATION=true` di `.env`, lalu `php artisan config:clear`. Akun baru selalu berperan Staff.
- "Forgot password" mengarah ke halaman info (reset dilakukan Admin lewat menu Pengguna), karena belum ada pengiriman email.

## Pengujian
`tests/Feature/WaresyncTest.php` menguji login, hak akses Admin/Staff, aturan stok (TRX-3 dan TRX-4), penghapusan yang dilindungi,
registrasi, render semua halaman, dan ekspor CSV. Jalankan dengan `php artisan test`.
