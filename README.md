# SAJI Inventory & POS

Sistem manajemen inventori bahan baku, aset inventaris cafe, dan pencatatan transaksi penjualan kasir (POS) berbasis Laravel.

> **Status Dokumen:** *Draft / README Sementara* — disusun mengikuti progres kode hingga commit `ce9cd3b` di branch `main` (*"wip: setup auth role, seeder user, dan kerangka layout tema saji"*).

---

## Ringkasan Progres Saat Ini

Hingga tahap ini, fondasi autentikasi, hak akses berbasis peran (*role*), *seeder* pengguna awal, serta struktur tata letak antarmuka utama dan tema SAJI telah berhasil disiapkan dan di-*push* ke repositori.

### Yang Sudah Dikerjakan
- **Inisialisasi Project & Konfigurasi:** Project Laravel siap dengan konfigurasi lingkungan (`.env`) dan struktur direktori aplikasi.
- **Autentikasi & Role Middleware:**
  - `app/Http/Controllers/AuthController.php` untuk proses masuk (*login*) dan keluar (*logout*).
  - `app/Http/Middleware/RoleMiddleware.php` serta pendaftaran *middleware* di `bootstrap/app.php`.
  - Kolom `role` pada tabel `users` melalui migrasi `database/migrations/2026_11_30_020051_add_role_to_users_table.php` dan penyesuaian pada `app/Models/User.php`.
- **Seeder Pengguna Awal:** `database/seeders/UserSeeder.php` (dipanggil melalui `database/seeders/DatabaseSeeder.php`) untuk akun awal dengan peran:
  - `owner`
  - `supervisor`
  - `leader`
  - `kasir`
  - `staff`
- **Layout Utama, Tema & Halaman Awal:**
  - Kerangka tata letak utama di `resources/views/layout/app.blade.php` beserta *partials* (`head.blade.php`, `header.blade.php`, `sidebar.blade.php`, `footer.blade.php`, `scripts.blade.php`).
  - Aset antarmuka dan tema kustom (`public/assets/` serta `public/css/saji-theme.css`).
  - Halaman masuk di `resources/views/auth/login.blade.php` dan kerangka awal `resources/views/dashboard.blade.php`.

### Yang Belum Dikerjakan (Tahap Berikutnya)
- Migrasi dan model database inti: `items`, `stock_movements`, `sales`, dan `sale_items`.
- Modul CRUD data barang/menu (`materials`, `assets-inventory`, `products`).
- Modul transaksi inventori, riwayat mutasi stok, serta barang rusak/kedaluwarsa (`stock-movements`, `damages`).
- Modul transaksi penjualan kasir (`sales`), laporan dasar (`reports`), serta pengisian data aktual pada `dashboard.blade.php`.

---

## Struktur Direktori Terkait (Saat Ini)

```text
saji-inventory-pos/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── AuthController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       └── User.php
├── bootstrap/
│   └── app.php
├── database/
│   ├── migrations/
│   │   └── 2026_11_30_020051_add_role_to_users_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── UserSeeder.php
├── public/
│   ├── assets/
│   └── css/
│       └── saji-theme.css
└── resources/
    └── views/
        ├── auth/
        │   └── login.blade.php
        ├── layout/
        │   ├── app.blade.php
        │   └── partials/
        │       ├── footer.blade.php
        │       ├── head.blade.php
        │       ├── header.blade.php
        │       ├── scripts.blade.php
        │       └── sidebar.blade.php
        └── dashboard.blade.php
```

---

## Panduan Menjalankan Lokal (Sementara)

1. Pastikan dependensi PHP dan Composer sudah terpasang, lalu masuk ke folder project:
   ```bash
   cd saji-inventory-pos
   ```
2. Salin `.env.example` ke `.env` (jika belum) dan sesuaikan kredensial database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Jalankan migrasi dan *seeder* awal:
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server pengembangan lokal (atau gunakan web server lokal seperti Laragon):
   ```bash
   php artisan serve
   ```

---

## Catatan Pengembangan
- File ini bersifat sementara dan akan diperbarui secara berkala seiring bertambahnya modul migrasi, *controller*, *route*, dan *view* pada tahapan berikutnya.