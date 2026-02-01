# Revco Note API - Dokumentasi Lengkap

## 📋 Deskripsi Proyek
Revco Note API adalah aplikasi dashboard berbasis web untuk mengelola dan mencatat dokumentasi API pribadi atau tim. Aplikasi ini memungkinkan pengguna untuk menyimpan layanan (services), kredensial (credentials) yang terenkripsi aman, dan daftar endpoint API dengan antarmuka yang modern (Dark Theme Glassmorphism).

## ✨ Fitur Utama
- **Manajemen Layanan (Service Management)**: Tambah, edit, dan hapus layanan API.
- **Penyimpanan Kredensial Aman**: Simpan Client ID, Client Secret, dan Auth Type dengan enkripsi database.
- **Manajemen Endpoint**: Catat endpoint URL dan metode HTTP (GET, POST, PUT, DELETE, dll).
- **Fitur Pencarian**: Cari layanan dengan cepat menggunakan search bar real-time.
- **Salin Cepat (Copy to Clipboard)**: Salin URL endpoint dengan satu klik.
- **Antarmuka Modern**: Desain Glassmorphism dengan tema gelap yang responsif.
- **Keamanan**: Login terproteksi dan data kredensial terenkripsi.

---

## 🛠️ Persyaratan Sistem
Sebelum menginstal, pastikan sistem Anda memiliki:
- **PHP** >= 8.2
- **Composer** (Manajer dependensi PHP)
- **Node.js** & **NPM** (Untuk compile aset frontend)
- **Database**: MySQL atau MariaDB

---

## 🚀 Instalasi & Konfigurasi

### 1. Clone atau Unduh Proyek
Salin folder proyek ini ke direktori web server Anda (misalnya `htdocs` untuk XAMPP atau folder projects Anda).

### 2. Instal Dependensi
Buka terminal/command prompt di dalam folder proyek dan jalankan:

```bash
# Instal dependensi PHP
composer install

# Instal dependensi Frontend
npm install
```

### 3. Konfigurasi Environment (.env)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan atur koneksi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```
*Pastikan Anda telah membuat database kosong di MySQL sesuai nama di atas.*

### 4. Generate App Key & Migrasi Database
Jalankan perintah berikut untuk mengenerate key aplikasi dan membuat tabel database:

```bash
php artisan key:generate
php artisan migrate --seed
```
*Perintah `--seed` akan membuat akun admin default secara otomatis.*

---

## 📖 Cara Penggunaan

### 1. Menjalankan Server (Localhost)
Jalankan dua terminal terpisah untuk:

**Terminal 1 (Server PHP):**
```bash
php artisan serve
```

**Terminal 2 (Compile Frontend):**
```bash
npm run dev
```
Akses aplikasi di browser melalui: `http://127.0.0.1:8000`

### 2. Login
Gunakan akun default berikut untuk masuk:
- **Email**: `admin@revco.id`
- **Password**: `password`

### 3. Mengelola Dashboard
#### Menambah Layanan Baru
1. Klik tombol **"+ Tambah Service"**.
2. Masukkan nama layanan (contoh: "Google Maps API").
3. Klik **Simpan**.

#### Mengedit Layanan
- Arahkan kursor ke kartu layanan.
- Klik ikon **Pensil** di sebelah nama layanan untuk mengubah nama.

#### Menambah Kredensial
1. Klik ikon **"+"** pada kartu layanan.
2. Pilih tipe autentikasi (OAuth2, API Key, dll).
3. Masukkan Client ID dan Secret (Data akan dienkripsi otomatis).
4. Klik **Simpan Credential**.

#### Melihat & Mengedit Kredensial
- Klik ikon **Mata** untuk melihat detail Client ID/Secret yang tersembunyi.
- Klik ikon **Pensil** pada baris kredensial untuk mengedit data.

#### Menambah Endpoint
1. Klik ikon **Link/Tautan** (hijau) di sebelah kredensial.
2. Masukkan URL endpoint, Nama Endpoint, dan Metode HTTP.
3. Klik **Simpan Endpoint**.

#### Fitur Pencarian & Copy
- Gunakan kolom **"Cari API..."** di atas untuk memfilter layanan.
- Klik ikon **Copy** di sebelah URL endpoint untuk menyalin tautan.

---

## ⚠️ Catatan Keamanan
- Kredensial (Client Secret) disimpan dalam database menggunakan enkripsi Laravel. Pastikan `APP_KEY` di file `.env` Anda tidak hilang, karena jika hilang, data terenkripsi tidak dapat dibuka kembali.

---

## 👨‍💻 Tech Stack
- **Backend**: Laravel 11
- **Frontend**: Blade, Tailwind CSS
- **Database**: MySQL
