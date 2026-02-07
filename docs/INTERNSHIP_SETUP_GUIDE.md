# Panduan Instalasi & Setup Project Dikbud
## Fitur Pendaftaran Internship

Dokumentasi ini menjelaskan langkah-langkah instalasi project hingga dapat mengakses fitur Internship baik dari sisi Admin maupun User.

---

## 📋 Persyaratan Sistem

| Software | Versi Minimum | Cek Versi |
|----------|---------------|-----------|
| PHP | 8.1+ | `php -v` |
| Composer | 2.0+ | `composer -V` |
| Node.js | 16+ | `node -v` |
| NPM | 8+ | `npm -v` |
| MySQL/MariaDB | 5.7+ / 10.3+ | `mysql -V` |

---

## 🚀 Langkah Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/mamelilea/dikbud.git
cd dikbud
```

### 2. Konfigurasi Environment

1. **Buka folder project di VS Code**
2. Di terminal VS Code atau terminal lain (pastikan berada di folder project `dikbud`), jalankan:

```bash
# Linux/Mac
cp .env.example .env

# Windows
copy .env.example .env
```

3. **Cari dan buka file `.env`** di VS Code (ada di root folder project)
4. Edit bagian database sesuai konfigurasi MySQL Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dikbud
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install Dependencies

Jalankan command berikut di **Terminal VS Code** atau terminal lain (pastikan berada di folder project `dikbud`):

```bash
composer install
php artisan key:generate
npm install
```

### 4. Setup Database

**A. Buat Database di phpMyAdmin:**
1. Buka browser, akses **http://localhost/phpmyadmin** (atau sesuai port XAMPP/Laragon Anda)
2. Klik tab **SQL** di menu atas
3. Paste dan jalankan query berikut:

```sql
CREATE DATABASE dikbud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Klik tombol **Go** atau **Kirim**

**B. Jalankan Migration (kembali ke Terminal VS Code):**

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 5. Jalankan Server

> ⚠️ **Penting**: Jalankan 2 command berikut di **2 terminal berbeda** (buka terminal baru dengan `Ctrl+Shift+` atau klik tombol + di panel terminal):

**Terminal 1:**
```bash
npm run dev
```

**Terminal 2:**
```bash
php artisan serve
```

Server akan berjalan di: **http://127.0.0.1:8000**

---

## 📧 Konfigurasi Email Notification (Wajib)

Fitur ini mengirimkan email ke admin setiap kali ada pendaftar baru.

### Setup Gmail SMTP (Gratis)

**Step 1: Buat App Password**

1. Buka link: **https://myaccount.google.com/apppasswords**
2. Login dengan akun Gmail Anda (pastikan 2-Step Verification sudah aktif)
3. Di kolom "Nama aplikasi", masukkan nama bebas (contoh: `Dikbud Internship`)
4. Klik tombol **Buat**
5. Akan muncul popup berisi **sandi 16 karakter** → **Copy dan simpan sandi ini**
6. Klik tombol **Selesai**

> ⚠️ **Catatan**: Jika tidak bisa akses halaman App Passwords, aktifkan dulu 2-Step Verification di [Google Security](https://myaccount.google.com/security)

**Step 2: Update File `.env`**

1. Buka folder project di **VS Code**
2. Cari dan buka file **`.env`** (ada di root folder project)
3. Cari bagian `MAIL_` dan update seperti berikut:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email-anda@gmail.com           # ← Ganti dengan email Gmail Anda
MAIL_PASSWORD=abcdefghijklmnop               # ← Paste password 16 huruf tadi (tanpa spasi)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=email-anda@gmail.com       # ← Ganti sama dengan MAIL_USERNAME
MAIL_FROM_NAME="Dinas Pendidikan dan Kebudayaan Kota Malang"   # ← Boleh diganti bebas

# Email admin untuk notifikasi pendaftar baru
ADMIN_INTERNSHIP_EMAIL=admin@example.com     # ← Ganti dengan email yang mau terima notifikasi
```

**Penjelasan:**
| Variable | Keterangan |
|----------|------------|
| `MAIL_USERNAME` | Email Gmail Anda |
| `MAIL_PASSWORD` | Password 16 karakter dari App Password (yang di-copy tadi, tanpa spasi) |
| `MAIL_FROM_ADDRESS` | Harus sama dengan `MAIL_USERNAME` |
| `MAIL_FROM_NAME` | Nama pengirim yang muncul di email |
| `ADMIN_INTERNSHIP_EMAIL` | Email yang akan menerima notifikasi pendaftar baru |

---

## 👤 Akses Admin Dashboard

### Login
- URL: `http://127.0.0.1:8000/auth/login`
- Dashboard: `http://127.0.0.1:8000/dashboard`

### Menu Internship

#### 1. Info Internship (`/dashboard/internship/info`)
Kelola kartu informasi yang tampil di halaman pendaftaran.

**Fitur:**
- ✅ Tambah/Edit/Hapus info
- ✅ Upload file untuk diunduh
- ✅ Custom icon Font Awesome

#### 2. Pendaftar Internship (`/dashboard/internship/applicant`)
Kelola data pendaftar internship.

**Fitur:**
- ✅ Lihat semua pendaftar
- ✅ Update status (Menunggu/Diterima/Ditolak)
- ✅ Download dokumen pendaftar
- ✅ **Email notifikasi otomatis** ke admin

**Status Pendaftaran:**
| Status | Warna | Keterangan |
|--------|-------|------------|
| pending | 🟡 Kuning | Menunggu review |
| accepted | 🟢 Hijau | Diterima |
| rejected | 🔴 Merah | Ditolak |

---

## 🌐 Halaman Publik (User)

### Pendaftaran Internship
URL: `http://127.0.0.1:8000/internship`

**Form Pendaftaran:**
| Field | Keterangan |
|-------|------------|
| Nama Lengkap | Nama pendaftar |
| NIM/NIS | Nomor induk |
| Asal Institusi | Perguruan tinggi/sekolah |
| Program Studi | Jurusan |
| Semester/Kelas | Semester saat ini |
| Email & Telepon | Kontak aktif |
| Keterampilan | Skill yang dimiliki |
| Periode Magang | Tanggal mulai & selesai |
| Dokumen | **Max 2MB**, format **PDF/DOC/DOCX** |

**Setelah Submit:**
- ✅ Popup sukses muncul
- ✅ Data tersimpan di database
- ✅ Email notifikasi ke admin

---

## 🔒 Fitur Keamanan

1. **CSRF Protection** - Token Laravel
2. **Honeypot** - Deteksi bot
3. **Rate Limiting** - Max 3 pendaftaran/jam/IP
4. **File Validation** - Max 2MB, PDF/DOC/DOCX only
5. **Content Scanning** - Scan file berbahaya

---

## 📁 Struktur File

```
app/
├── Http/Controllers/
│   ├── Dashboard/
│   │   ├── InternshipInfoController.php
│   │   └── InternshipApplicantController.php
│   └── Home/
│       └── InternshipController.php
├── Mail/
│   └── InternshipApplicationNotification.php  ← Email class
├── Models/
│   ├── InternshipInfo.php
│   └── InternshipApplicant.php

resources/views/
├── emails/
│   └── internship-application-notification.blade.php  ← Email template
└── home/pages/internship/
    └── index.blade.php

public/assets/css/home/internship.css
```

---

## 🛠️ Troubleshooting

| Error | Solusi |
|-------|--------|
| Class not found | `composer dump-autoload` |
| Storage link error | `php artisan storage:link` |
| Permission denied | `chmod -R 775 storage bootstrap/cache` |
| Email tidak terkirim | Cek `.env` SMTP config, pastikan pakai App Password Gmail |
| Error 422 submit form | Cek ukuran file (max 2MB), format (PDF/DOC/DOCX) |

---

*Terakhir diperbarui: Februari 2026*
