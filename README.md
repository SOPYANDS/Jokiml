# Sistem Joki Mobile Legends (Jokiml)

## salva novian dinata 2305101023

Sistem Layanan Joki Mobile Legends berbasis **REST API & Web Interface** yang dibangun menggunakan **Laravel 13** dan **Laravel Sanctum** untuk memenuhi tugas **UTS Pemrograman WEB Fullstack**.

Sistem menerapkan **Authentication**, **Role-Based Access Control (RBAC)**, relasi database, serta alur pemesanan joki, pembayaran, dan manajemen status oleh admin.

---

# Dokumen Pengumpulan UTS

- [Laporan dan Dokumentasi Sistem](public/Docs/Documentation-system.jokiml.pdf)
- [API Documentation](public/Docs/api-documentation.pdf)
- [Postman Collection](Jokiml.postman_collection.json)

---

# Fitur Sistem

## Admin

- Login & Logout
- Kelola Data Paket Joki (CRUD)
- Melihat Semua Data Pesanan Masuk
- Memverifikasi (Approve/Reject) Pembayaran Pesanan
- Mengubah Status Pengerjaan Joki (Menunggu Pembayaran, Menunggu Verifikasi, Diproses, Selesai, Dibatalkan)

## User (Customer)

- Registrasi Akun Pelanggan
- Login & Logout
- Melihat Katalog Paket Joki (Public)
- Melakukan Pemesanan Joki (Mengisi ID ML, Server ID, Nickname, & Catatan)
- Mengunggah Bukti Pembayaran (Upload Proof of Payment)
- Melihat Riwayat Pesanan & Status Pengerjaan Joki secara Real-time

---

# Instalasi Project

## 1. Clone Repository

```bash
git clone https://github.com/salvanovian/jokiml.git
```

Masuk ke folder project:

```bash
cd Jokiml
```

---

## 2. Install Dependency

```bash
composer install
npm install
```

---

## 3. Copy File Environment

Windows:

```bash
copy .env.example .env
```

Linux/Mac:

```bash
cp .env.example .env
```

---

## 4. Generate Application Key

```bash
php artisan key:generate
```

---

## 5. Konfigurasi Database

Edit file `.env` (Secara default project dikonfigurasi menggunakan SQLite demi kemudahan testing, namun Anda juga bisa menyesuaikannya ke MySQL).

**Menggunakan SQLite (Default):**
```env
DB_CONNECTION=sqlite
```
*(Catatan: Laragon/Laravel akan otomatis membuat berkas database.sqlite di folder database/ jika belum ada)*

**Menggunakan MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jokiml
DB_USERNAME=root
DB_PASSWORD=
```

---

## 6. Jalankan Migration

```bash
php artisan migrate
```

---

## 7. Jalankan Seeder

```bash
php artisan db:seed
```

---

## 8. Build Aset Frontend (Tailwind/Vite)

```bash
npm run build
```

---

## 9. Jalankan Server

```bash
php artisan serve
```

Server akan berjalan pada:

```text
http://127.0.0.1:8000
```

---

# Akun Default

Untuk menguji fitur Admin, Anda dapat menggunakan akun bawaan berikut atau membuatnya langsung melalui register/seeder:

**Admin:**
```text
Email    : admin@jokiml.com
Password : password
```

**Customer:**
```text
Email    : budi@example.com
Password : password123
```

---

# Endpoint API

## Authentication

| Method | Endpoint       | Keterangan       |
|--------|----------------|------------------|
| POST   | /api/register  | Registrasi akun  |
| POST   | /api/login     | Login             |
| POST   | /api/logout    | Logout            |

---

## Packages (Paket Joki)

| Method | Endpoint                  | Keterangan                             |
|--------|---------------------------|----------------------------------------|
| GET    | /api/packages             | Melihat semua paket joki (Public)      |
| GET    | /api/packages/{id}        | Melihat detail paket joki (Public)     |
| POST   | /api/admin/packages       | Menambahkan paket joki baru (Admin)    |
| PUT    | /api/admin/packages/{id}  | Mengupdate data paket joki (Admin)     |
| DELETE | /api/admin/packages/{id}  | Menghapus data paket joki (Admin)      |

---

## Orders (Pemesanan Joki)

| Method | Endpoint                      | Keterangan                                     |
|--------|-------------------------------|------------------------------------------------|
| GET    | /api/orders                   | Melihat daftar pesanan pelanggan (Customer)    |
| GET    | /api/orders/{id}              | Melihat detail pesanan pelanggan (Customer)    |
| POST   | /api/orders                   | Membuat pesanan joki baru (Customer)           |
| POST   | /api/orders/{id}/payment      | Mengunggah bukti pembayaran (Customer)         |
| GET    | /api/admin/orders             | Melihat semua pesanan masuk (Admin)            |
| POST   | /api/admin/orders/{id}/verify | Memverifikasi pembayaran (Approve/Reject) (Admin)|
| POST   | /api/admin/orders/{id}/status | Mengubah status pengerjaan joki (Admin)        |

---

# Struktur Folder Penting

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── AuthController.php
│   │       ├── PackageController.php
│   │       ├── OrderController.php
│   │       └── AdminController.php
│   └── Middleware/
│       └── EnsureUserIsAdmin.php
│
├── Models/
│   ├── User.php
│   ├── Package.php
│   ├── Order.php
│   └── Payment.php
│
database/
├── migrations/
├── seeders/
│   └── DatabaseSeeder.php
│
routes/
├── api.php
└── web.php
```

---

# Relasi Database

```text
User (1) ──── (N) Order
Package (1) ──── (N) Order
Order (1) ──── (1) Payment
```

| Tabel             | Relasi                                |
|-------------------|---------------------------------------|
| users             | hasMany → orders                      |
| packages          | hasMany → orders                      |
| orders            | belongsTo → users                     |
| orders            | belongsTo → packages                  |
| orders            | hasOne → payments                     |
| payments          | belongsTo → orders                    |

---

# Teknologi yang Digunakan

- PHP 8.3+
- Laravel 13
- Laravel Sanctum
- Tailwind CSS & Blade Templates
- SQLite / MySQL
