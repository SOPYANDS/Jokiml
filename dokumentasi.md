# Dokumentasi Sistem: Aplikasi Joki Mobile Legends (UTS-WEB)

## 1. Deskripsi Umum
Aplikasi ini adalah platform layanan "joki" (boosting rank) akun Mobile Legends berbasis web. Platform ini memfasilitasi transaksi antara pelanggan yang ingin menaikkan tier rank akun mereka dengan penyedia layanan (admin/joki). Aplikasi ini dibangun menggunakan framework **Laravel** dan menggunakan otentikasi berbasis sesi (session-based authentication) standar.

---

## 2. Hak Akses dan Pengguna (Roles)
Sistem memiliki dua jenis hak akses utama yang diatur dalam database:

* **Admin** 
  Bertugas mengelola operasional joki. Admin memiliki wewenang untuk:
  - Mengelola master data Paket Joki (Tambah, Edit, Hapus).
  - Melihat semua pesanan yang masuk dari pelanggan.
  - Memverifikasi bukti pembayaran pelanggan (Approve/Reject).
  - Mengubah status pesanan (misal: dari "Diproses" menjadi "Selesai").

* **Pelanggan (Customer)**
  Pengguna publik yang menggunakan layanan. Pelanggan dapat:
  - Mendaftarkan akun dan login.
  - Memilih paket joki yang tersedia.
  - Membuat pesanan baru dengan memberikan informasi spesifik akun ML (ID, Server, Nickname).
  - Mengunggah foto/gambar bukti transfer pembayaran.
  - Memantau status pesanan mereka melalui dashboard.

---

## 3. Arsitektur Database (Entity Relationship)
Sistem menggunakan basis data relasional (MySQL/SQLite) dengan 4 tabel utama:

1. **`users`**
   Menyimpan data akun pengguna. Field penting: `role` (untuk membedakan 'admin' dan 'pelanggan'), `name`, `email`, `password`, dan nomor `whatsapp`.
2. **`packages` (Paket Joki)**
   Katalog produk layanan joki. Field penting: `name` (misal: Warrior to Elite), `price` (harga), `estimate` (estimasi waktu pengerjaan), dan `description`.
3. **`orders` (Pesanan)**
   Menyimpan setiap transaksi. Memiliki relasi *Foreign Key* ke `users` (siapa yang memesan) dan `packages` (paket apa yang dipesan). Field penting: `ml_id`, `server_id`, `nickname`, `note`, `total` (total harga), dan `status` pesanan.
4. **`payments` (Pembayaran)**
   Menyimpan data bukti bayar untuk setiap pesanan. Memiliki relasi ke `orders`. Field penting: `proof` (path file gambar) dan `status` (Menunggu Verifikasi, Diterima, Ditolak).

---

## 4. Alur Kerja Sistem (Workflow)

### A. Alur Pemesanan Joki (Pelanggan)
1. **Pilih Paket:** Pelanggan (yang sudah login) menekan tombol "Pesan" pada paket joki yang diinginkan.
2. **Isi Data Akun:** Pelanggan mengisi form yang meminta ID ML, Server ID, dan Nickname yang akurat.
3. **Checkout:** Sistem membuat record di tabel `orders` dengan status awal **"Menunggu Pembayaran"**.
4. **Upload Bukti:** Pelanggan diarahkan ke halaman detail pesanan. Di sana mereka harus mengunggah file gambar bukti transfer.
5. **Tunggu Verifikasi:** Setelah bukti diunggah, pesanan otomatis berubah status menjadi **"Menunggu Verifikasi"**. Pelanggan menunggu tindakan admin.

### B. Alur Pengerjaan & Verifikasi (Admin)
1. **Cek Pembayaran Masuk:** Admin melihat notifikasi/daftar pesanan dengan status *Menunggu Verifikasi*.
2. **Validasi:** Admin melihat gambar bukti transfer. 
   - Jika valid, admin menekan tombol **Approve**. Sistem mengubah status pesanan menjadi **"Diproses"**.
   - Jika palsu/tidak valid, admin menekan tombol **Reject**. Sistem akan mengubah pesanan kembali menjadi *Menunggu Pembayaran*.
3. **Pengerjaan Joki:** Tim joki mulai memproses akun pelanggan.
4. **Penyelesaian:** Jika rank target sudah tercapai, admin secara manual mengubah status pesanan tersebut menjadi **"Selesai"** melalui panel admin.

---

## 5. Daftar Endpoint / Routing Utama

Aplikasi menggunakan Web Middleware (menerima input form biasa / `x-www-form-urlencoded` dan menggunakan `X-CSRF-TOKEN`).

### Rute Publik
- `GET /` : Landing page (katalog paket dan informasi layanan).

### Rute Autentikasi (Breeze/UI)
- `GET /register` & `POST /register` : Pendaftaran akun pelanggan.
- `GET /login` & `POST /login` : Proses masuk ke sistem.
- `POST /logout` : Keluar dari sesi.

### Rute Pelanggan (Proteksi Middleware: `auth`)
- `GET /dashboard` : Halaman daftar riwayat pesanan milik pelanggan tersebut.
- `GET /orders/create/{package}` : Halaman formulir order joki.
- `POST /orders` : Proses submit/simpan order baru ke database.
- `GET /orders/{order}` : Melihat progres/detail spesifik suatu pesanan.
- `POST /orders/{order}/payment` : Endpoint untuk proses upload file bukti pembayaran.

### Rute Admin (Proteksi Middleware: `auth`, `admin`)
- `GET /admin/dashboard` : Halaman ringkasan/statistik admin.
- `GET/POST/PUT/DELETE /admin/packages` : Endpoint CRUD untuk mengatur list Paket Joki.
- `GET /admin/orders` : Menampilkan seluruh daftar pesanan pelanggan dari database.
- `POST /admin/orders/{order}/verify` : Endpoint eksekusi persetujuan pembayaran (Approve/Reject).
- `POST /admin/orders/{order}/status` : Endpoint mengubah status pesanan secara bebas (Diproses, Selesai, Dibatalkan).

---

## 6. Teknologi & Stack
- **Framework:** Laravel (PHP)
- **Frontend / Tampilan:** Blade Template Engine + TailwindCSS
- **Manajemen State / Keamanan:** Laravel Session, CSRF Protection, Form Request Validation.
- **Penyimpanan File:** Laravel Local Storage (public disk) untuk gambar bukti bayar.
