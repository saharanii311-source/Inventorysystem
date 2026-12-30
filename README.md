# Stokita — Sistem Inventory

Aplikasi inventory berbasis Laravel 12 untuk mencatat produk, stok masuk/keluar, dan laporan persediaan. Aplikasi menyediakan dua jenis akses: **admin** dan **petugas gudang/kasir**.

## Fitur

- Login dengan pembatasan percobaan masuk dan hak akses berdasarkan peran.
- Admin dapat menambah, mencari, mengubah, dan menghapus produk yang belum memiliki stok atau riwayat transaksi.
- Admin dan petugas dapat mencatat stok masuk/keluar; transaksi tersimpan bersama pengguna, jumlah, perubahan stok, waktu, dan catatan.
- Stok keluar ditolak jika jumlahnya melebihi stok tersedia.
- Dashboard berisi ringkasan produk, stok menipis, transaksi terbaru, serta total barang masuk/keluar hari ini.
- Laporan transaksi dapat difilter berdasarkan tanggal dan diunduh sebagai CSV.

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi PDO SQLite (atau PDO MySQL jika memilih MySQL).
- Composer 2.
- XAMPP, jika ingin menjalankan aplikasi melalui Apache lokal.

## Instalasi lokal

Jalankan perintah berikut dari folder proyek:

```powershell
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Konfigurasi awal menggunakan SQLite di `database/database.sqlite`; tidak perlu membuat database terpisah.

### Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@inventory.test` | `Admin123!` |
| Petugas gudang/kasir | `gudang@inventory.test` | `Gudang123!` |

Ganti kata sandi akun demo sebelum aplikasi digunakan di lingkungan produksi.

### Menggunakan MySQL XAMPP (opsional)

Buat database kosong, lalu sesuaikan konfigurasi `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`. Setelah itu jalankan:

```powershell
php artisan config:clear
php artisan migrate --seed
```

Pastikan Apache dan MySQL XAMPP berjalan. Untuk menggunakan Apache, arahkan document root virtual host ke folder `public` proyek; jangan arahkan document root langsung ke folder utama proyek.
