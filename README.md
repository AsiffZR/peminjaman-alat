# 🎯 Aplikasi Peminjaman Alat

Aplikasi web untuk mengelola peminjaman dan pengembalian alat dengan sistem role-based access control (Admin, Petugas, Peminjam).

## 📋 Fitur Utama

### Admin
- ✅ Kelola User (Create, Read, Update, Delete)
- ✅ Kelola Kategori Alat
- ✅ Kelola Data Alat (inventori)
- ✅ View Dashboard dengan statistik lengkap
- ✅ Activity Logging

### Petugas
- ✅ Verifikasi Peminjaman (Approve/Reject)
- ✅ Catat Pengembalian Alat
- ✅ Cetak Laporan Peminjaman
- ✅ Cetak Laporan Pengembalian
- ✅ Filter Laporan berdasarkan Tanggal dan Status
- ✅ Perhitungan Denda Otomatis

### Peminjam
- ✅ Browse Daftar Alat Tersedia
- ✅ Ajukan Peminjaman Alat
- ✅ Lihat Status Peminjaman
- ✅ View History Peminjaman
- ✅ Self Register

## 🛠 Teknologi

- **Framework**: Laravel 12
- **Database**: SQLite
- **Frontend**: Bootstrap 5
- **Icons**: Bootstrap Icons
- **PHP Version**: 8.4.1
- **Testing**: Pest

## 📦 Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd peminjaman-alat
```

### 2. Install Dependencies
```bash
composer install
npm install && npm run build
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
php artisan migrate
php artisan db:seed --class=TestDataSeeder
```

### 5. Jalankan Server
```bash
php artisan serve
```

Server akan berjalan di `http://127.0.0.1:8000`

## 🔐 Demo Account

### Admin
- Email: `admin@example.com`
- Password: `password`
- Akses: Kelola user, kategori, alat, dan melihat laporan

### Petugas
- Email: `petugas@example.com`
- Password: `password`
- Akses: Verifikasi peminjaman, catat pengembalian, laporan

### Peminjam
- Email: `peminjam@example.com`
- Password: `password`
- Akses: Browse alat, ajukan peminjaman

## 📁 Struktur Database

### Users Table
- id (Primary Key)
- name
- email (unique)
- password
- role (admin, petugas, peminjam)
- no_identitas
- alamat
- no_telp
- timestamps
- soft deletes

### Kategoris Table
- id (Primary Key)
- nama (unique)
- deskripsi
- timestamps
- soft deletes

### Alats Table
- id (Primary Key)
- nama
- deskripsi
- kategori_id (Foreign Key)
- jumlah
- jumlah_tersedia
- kondisi (baik, rusak, sedang_diperbaiki)
- lokasi
- timestamps
- soft deletes

### Peminjamen Table
- id (Primary Key)
- user_id (Foreign Key)
- alat_id (Foreign Key)
- tanggal_peminjaman
- tanggal_pengembalian_rencana
- tanggal_pengembalian_aktual (nullable)
- jumlah
- status (pending, disetujui, ditolak, dikembalikan)
- keterangan
- disetujui_oleh (Foreign Key - User)
- disetujui_at
- timestamps
- soft deletes

### Pengembalians Table
- id (Primary Key)
- peminjaman_id (Foreign Key)
- tanggal_pengembalian
- jumlah_dikembalikan
- kondisi_alat (baik, rusak)
- catatan
- denda (decimal)
- diterima_oleh (Foreign Key - User)
- timestamps
- soft deletes

### Activity Logs Table
- id (Primary Key)
- user_id (Foreign Key)
- aksi
- model (nama model yang diakses)
- model_id
- deskripsi
- timestamps

## 🚀 Fitur & Workflow

### Workflow Peminjaman Alat

1. **Peminjam Browse Alat**
   - Kunjungi menu "Daftar Alat"
   - Filter berdasarkan kategori atau cari nama alat
   - Lihat detail alat dan stok tersedia

2. **Peminjam Ajukan Peminjaman**
   - Klik "Pinjam" pada alat yang diinginkan
   - Masukkan jumlah yang ingin dipinjam
   - Tentukan tanggal pengembalian rencana
   - Submit pengajuan

3. **Petugas Verifikasi**
   - Lihat daftar peminjaman pending di "Verifikasi Peminjaman"
   - Lihat detail peminjaman
   - Approve atau Reject dengan alasan

4. **Petugas Catat Pengembalian**
   - Kunjungi menu "Pengembalian"
   - Klik "Catat Pengembalian"
   - Pilih peminjaman yang dikembalikan
   - Input jumlah dikembalikan, kondisi, denda (jika ada)
   - Submit

5. **Peminjam Lihat Status**
   - Kunjungi "Peminjaman Saya"
   - Lihat status di tab sesuai status (Pending/Aktif/Selesai)
   - Lihat detail pengembalian dan denda (jika ada)

### Fitur Admin

1. **Kelola User**
   - Create user baru dengan role tertentu
   - Edit informasi user
   - Hapus user

2. **Kelola Kategori**
   - Tambah kategori alat
   - Edit kategori
   - Hapus kategori

3. **Kelola Alat**
   - Tambah alat baru dengan kategori
   - Edit detail alat, stok, kondisi
   - Hapus alat dari inventori

4. **Dashboard Admin**
   - Total user
   - Total alat
   - Peminjaman pending
   - Alat tersedia

### Fitur Petugas

1. **Verifikasi Peminjaman**
   - Lihat daftar pengajuan peminjaman
   - Approve peminjaman (update stok otomatis)
   - Reject dengan alasan

2. **Catat Pengembalian**
   - Lihat peminjaman aktif
   - Catat pengembalian
   - Hitung denda otomatis jika terlambat
   - Update status menjadi dikembalikan

3. **Laporan**
   - Laporan Peminjaman dengan filter tanggal & status
   - Laporan Pengembalian dengan filter tanggal
   - Cetak laporan untuk dokumentasi

### Activity Logging

Sistem mencatat setiap aktivitas penting:
- Login/Logout
- Create/Update/Delete user, kategori, alat
- Approve/Reject peminjaman
- Catat pengembalian

## 🎨 UI/UX Features

- ✅ Responsive Design (Mobile, Tablet, Desktop)
- ✅ Modern Dashboard dengan Metric Cards
- ✅ User-friendly Navigation
- ✅ Bootstrap Icons Integration
- ✅ Form Validation dengan Error Display
- ✅ Status Badges dengan Color Coding
- ✅ Tabbed Interface untuk Data Organization
- ✅ Modal Dialog untuk Konfirmasi

## 🔒 Security

- ✅ Password Hashing (bcrypt)
- ✅ CSRF Protection
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ Role-based Access Control (Middleware)
- ✅ Soft Deletes untuk Data Safety

## 📝 Form Validation

Semua form dilengkapi dengan validasi:
- Required fields
- Email format validation
- Unique constraints (email, no_identitas)
- Numeric validation
- Date validation
- File type validation (jika ada)

## 🐛 Known Issues & Future Improvements

### Fitur yang bisa dikembangkan:
- [ ] PDF Export untuk Laporan
- [ ] Email Notification
- [ ] SMS Reminder untuk Pengembalian
- [ ] Dashboard Chart/Graph
- [ ] Barcode/QR Code untuk Alat
- [ ] Multi-language Support
- [ ] Dark Mode Theme
- [ ] API REST untuk Mobile App
- [ ] Import/Export Data Excel

## 📧 Support

Untuk pertanyaan atau laporan bug, silahkan hubungi tim pengembang.

## 📄 Lisensi

Project ini bersifat open source untuk keperluan pendidikan.

---

**Selamat menggunakan Aplikasi Peminjaman Alat!** 🎉
