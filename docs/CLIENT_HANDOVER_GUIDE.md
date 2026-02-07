# Panduan Lengkap Client Handover

## Update Fitur Internship - Dinas Pendidikan dan Kebudayaan

---

## 📋 Daftar Isi

1. [Update dari Repository](#1-update-dari-repository)
2. [Transfer ke Repository Sendiri](#2-transfer-ke-repository-sendiri)
3. [Setup Local Development](#3-setup-local-development)
4. [Deploy ke Production](#4-deploy-ke-production)
5. [Troubleshooting](#5-troubleshooting)

---

## 1. Update dari Repository

> ⚠️ **Catatan**: Bagian ini untuk update project dari repository developer. Jika ingin memindahkan ke repository sendiri, lanjut ke [bagian 2](#2-transfer-ke-repository-sendiri).

### Step 1: Backup Database (Penting!)

Sebelum update, backup database terlebih dahulu:

```bash
# Export database via terminal
mysqldump -u root -p dikbud > backup_dikbud_$(date +%Y%m%d).sql

# Atau via phpMyAdmin:
# 1. Buka phpMyAdmin
# 2. Pilih database dikbud
# 3. Klik tab "Export"
# 4. Klik "Go" untuk download
```

### Step 2: Pull Update Terbaru

```bash
cd dikbud
git pull origin main
```

### Step 3: Install Dependencies Baru (Jika Ada)

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### Step 4: Jalankan Migration (Jika Ada)

```bash
php artisan migrate
```

### Step 5: Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

---

## 2. Transfer ke Repository Sendiri

> 🎯 **Tujuan**: Memindahkan project ke repository GitHub Anda sendiri sebagai project baru (fresh start, tanpa history commit sebelumnya).

### Metode A: Fresh Start (Direkomendasikan)

Metode ini menghapus semua history git dan memulai dari awal.

#### Step 1: Update ke Versi Terbaru

```bash
cd dikbud
git pull origin main
```

#### Step 2: Hapus Folder .git

**Windows (PowerShell):**

```powershell
Remove-Item -Recurse -Force .git
```

**Windows (CMD):**

```cmd
rmdir /s /q .git
```

**Linux/Mac:**

```bash
rm -rf .git
```

#### Step 3: Buat Repository Baru di GitHub

1. Buka https://github.com/new
2. Isi nama repository (contoh: `website-dikbud`)
3. Pilih **Private** (agar tidak publik)
4. **JANGAN** centang "Add README" atau ".gitignore"
5. Klik **Create repository**

#### Step 4: Initialize Git Baru

```bash
git init
git add .
git commit -m "Initial commit - Website Dikbud dengan fitur Internship"
```

#### Step 5: Push ke Repository Baru

Ganti `USERNAME` dengan username GitHub Anda dan `REPO-NAME` dengan nama repository:

```bash
git remote add origin https://github.com/USERNAME/REPO-NAME.git
git branch -M main
git push -u origin main
```

#### Step 6: Verifikasi

1. Buka repository di GitHub
2. Pastikan semua file sudah terupload
3. Pastikan history hanya ada 1 commit (Initial commit)

---

### Metode B: Fork Repository (Alternatif)

Jika ingin tetap terhubung dengan repository asli untuk update di masa depan:

1. Buka repository asli di GitHub
2. Klik tombol **Fork** di kanan atas
3. Pilih akun GitHub tujuan
4. Repository akan di-copy ke akun Anda

> ⚠️ **Catatan**: Metode ini akan menyimpan history commit sebelumnya.

---

## 3. Setup Local Development

### Persyaratan Sistem

| Software | Versi | Cek Versi     |
| -------- | ----- | ------------- |
| PHP      | 8.1+  | `php -v`      |
| Composer | 2.0+  | `composer -V` |
| Node.js  | 16+   | `node -v`     |
| NPM      | 8+    | `npm -v`      |
| MySQL    | 5.7+  | `mysql -V`    |

### Step-by-Step

#### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/REPO-NAME.git
cd REPO-NAME
```

#### 2. Copy Environment File

**Windows:**

```cmd
copy .env.example .env
```

**Linux/Mac:**

```bash
cp .env.example .env
```

#### 3. Edit File .env

Buka file `.env` dan sesuaikan:

```env
APP_NAME="Dinas Pendidikan dan Kebudayaan"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dikbud
DB_USERNAME=root
DB_PASSWORD=

# Email (untuk notifikasi pendaftar internship)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email@gmail.com
MAIL_PASSWORD=xxxx-xxxx-xxxx-xxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=email@gmail.com
MAIL_FROM_NAME="Dinas Pendidikan dan Kebudayaan"

ADMIN_INTERNSHIP_EMAIL=admin@dikbud.go.id
```

#### 4. Install Dependencies

```bash
composer install
npm install
```

#### 5. Generate Key & Setup Database

```bash
php artisan key:generate
```

Buat database di phpMyAdmin:

```sql
CREATE DATABASE dikbud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Jalankan migration:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

#### 6. Jalankan Server

**Terminal 1:**

```bash
npm run dev
```

**Terminal 2:**

```bash
php artisan serve
```

Akses: http://127.0.0.1:8000

---

## 4. Deploy ke Production

### Perbedaan Local vs Production

| Aspek     | Local                   | Production                        |
| --------- | ----------------------- | --------------------------------- |
| APP_ENV   | `local`                 | `production`                      |
| APP_DEBUG | `true`                  | `false`                           |
| APP_URL   | `http://127.0.0.1:8000` | `https://dikbud.malangkota.go.id` |
| Assets    | `npm run dev`           | `npm run build`                   |

### Konfigurasi .env untuk Production

```env
APP_NAME="Dinas Pendidikan dan Kebudayaan"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dikbud.malangkota.go.id

# Database Production
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nama_database_production
DB_USERNAME=user_database
DB_PASSWORD=password_database

# Email Production
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email-resmi@gmail.com
MAIL_PASSWORD=xxxx-xxxx-xxxx-xxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=email-resmi@gmail.com
MAIL_FROM_NAME="Dinas Pendidikan dan Kebudayaan Kota Malang"

ADMIN_INTERNSHIP_EMAIL=admin@dikbud.malangkota.go.id
```

### Deploy Steps

#### Step 1: Upload Files ke Server

Upload semua file **KECUALI**:

- `node_modules/`
- `vendor/`
- `.git/`
- `.env` (buat manual di server)

#### Step 2: Setup di Server

```bash
cd /path/to/website

# Install dependencies
composer install --no-dev --optimize-autoloader
npm install

# Build assets untuk production
npm run build

# Setup Laravel
php artisan key:generate
php artisan migrate
php artisan storage:link

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Step 3: Set Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### Step 4: Konfigurasi Web Server

**Apache (.htaccess sudah include di public/)**

Pastikan DocumentRoot mengarah ke folder `public`:

```apache
DocumentRoot /var/www/dikbud/public
```

**Nginx:**

```nginx
server {
    listen 80;
    server_name dikbud.malangkota.go.id;
    root /var/www/dikbud/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 5. Troubleshooting

| Error                                 | Solusi                                              |
| ------------------------------------- | --------------------------------------------------- |
| Class not found                       | `composer dump-autoload`                            |
| Storage link error                    | `php artisan storage:link`                          |
| Permission denied (Linux)             | `chmod -R 775 storage bootstrap/cache`              |
| 500 Internal Server Error             | Cek `storage/logs/laravel.log`                      |
| Email tidak terkirim                  | Pastikan MAIL_PASSWORD adalah App Password Gmail    |
| File upload gagal                     | Cek ukuran file (max 2MB) dan format (PDF/DOC/DOCX) |
| Form submit tapi tidak ada konfirmasi | Cek ukuran file, mungkin melebihi batas             |

### Cek Log Error

```bash
# Lihat 50 baris terakhir log
tail -50 storage/logs/laravel.log
```

---

## 📞 Catatan Penting

1. **Jangan share file `.env`** - berisi kredensial database dan email
2. **Backup database rutin** - terutama sebelum update
3. **Test di local dulu** sebelum deploy ke production
4. **Gunakan HTTPS** di production untuk keamanan

---

_Terakhir diperbarui: Februari 2026_
