# Lab10Web_php_oop - Praktikum 10 & 11: PHP OOP, Framework Modular, dan Autentikasi

## Deskripsi Project

Aplikasi web berbasis PHP Object-Oriented Programming (OOP) yang melanjutkan kerangka modular Praktikum 10 dengan integrasi fitur autentikasi dan manajemen sesi Praktikum 11. Aplikasi ini memisahkan logika ke dalam _class library_ (`Database`, `Form`, dan `Auth`), konfigurasi database terpusat (`config.php`), _front controller_ dengan _whitelist routing_ (`index.php`), _URL rewrite_ (`.htaccess`), komponen _template_ dinamis (`header`, `sidebar`, `footer`), serta pembatasan hak akses berbasis status login dan _role_.

## Kebutuhan Perangkat

- Windows 10/11
- XAMPP (Apache dengan `mod_rewrite` aktif & MySQL / MariaDB)
- PHP 8.x
- Browser, Visual Studio Code, dan Git

## Instalasi dan Konfigurasi Database

1. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Letakkan folder proyek `Lab10Web_php_oop` di dalam direktori `C:\xampp\htdocs\`.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`) dan siapkan database berikut:
   - **`latihan1`** (database utama aplikasi modular):
     - `data_barang` (`id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`)
     - `artikel` (`id_artikel`, `judul`, `kategori`, `status`, `tag`, `isi`, `created_at`)
     - `kategori` (`id_kategori`, `nama_kategori`, `keterangan`)
     - `users` (`id`, `nama`, `email`, `password_hash`, `role`)
   - **`latihan_oop`** (database latihan mandiri `latihan3.php`):
     - `users` (`id`, `nama`, `email`)
4. Sesuaikan kredensial `host`, `username`, `password`, dan `db_name` (`latihan1`) pada file `config.php`.
5. Pastikan modul `mod_rewrite` dan direktif `AllowOverride All` aktif pada konfigurasi Apache (`C:\xampp\apache\conf\httpd.conf`).

## Perubahan Skema Tabel `users` (Praktikum 11)

Tabel `users` pada database `latihan1` menyimpan kredensial pengguna secara aman dengan _password hash_ satu arah (`password_hash()`) dan _role_ default `'user'`:

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```

# Lab10Web_php_oop - Praktikum 10, 11 & 12: PHP OOP, Autentikasi, dan Integrasi REST API (JSON & Fetch/AJAX)

## Deskripsi Project

Aplikasi web berbasis PHP Object-Oriented Programming (OOP) yang mengembangkan kerangka modular Praktikum 10 dan sistem autentikasi berbasis sesi Praktikum 11 dengan integrasi **REST API** serta **Fetch/AJAX** pada Praktikum 12. Aplikasi ini menyediakan _endpoint_ JSON murni (`api/artikel.php`) yang terpisah dari _template_ HTML dan antarmuka dinamis (`module/artikel/api-demo.php`) untuk membaca, menambah, mengubah, dan menghapus data artikel tanpa memuat ulang seluruh halaman (_no page reload_).

## Kebutuhan Perangkat

- Windows 10/11
- XAMPP (Apache dengan `mod_rewrite` aktif & MySQL / MariaDB)
- PHP 8.x
- Browser modern (dengan DevTools), Visual Studio Code, dan Git

## Instalasi dan Konfigurasi Database

1. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Letakkan folder proyek `Lab10Web_php_oop` di dalam direktori `C:\xampp\htdocs\`.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`) dan pastikan database **`latihan1`** tersedia dengan tabel berikut:
   - `data_barang` (`id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`)
   - `artikel` (`id_artikel`, `judul`, `kategori`, `status`, `tag`, `isi`, `created_at`)
   - `kategori` (`id_kategori`, `nama_kategori`, `keterangan`)
   - `users` (`id`, `nama`, `email`, `password_hash`, `role`)
4. Sesuaikan kredensial `host`, `username`, `password`, dan `db_name` (`latihan1`) pada file `config.php`.
5. Pastikan modul `mod_rewrite` dan direktif `AllowOverride All` aktif pada konfigurasi Apache (`C:\xampp\apache\conf\httpd.conf`).

## Struktur Folder

```text
Lab10Web_php_oop/
├── .htaccess                  # Aturan URL rewrite Apache
├── config.php                 # Konfigurasi koneksi database MySQLi terpusat
├── index.php                  # Front controller, session_start(), & whitelist routing
├── README.md                  # Dokumentasi proyek
├── api/
│   └── artikel.php            # Endpoint REST API JSON murni (GET, POST, PUT/PATCH, DELETE)
├── assets/
│   ├── css/style.css          # Stylesheet tata letak, tabel, form, alert, & kartu API
│   ├── gambar/                # Penyimpanan gambar produk barang
│   └── js/
│       └── artikel-api.js     # Logika Fetch API (AJAX) & manipulasi DOM dinamis
├── class/
│   ├── Auth.php               # Class manajemen status login, session user, & cek role
│   ├── Database.php           # Class koneksi MySQLi, prepared statement, query user & API artikel
│   └── Form.php               # Class pembangkit elemen form HTML dinamis
├── module/
│   ├── admin/
│   │   └── kelola.php         # Halaman pengelolaan pengguna khusus role admin
│   ├── artikel/
│   │   ├── index.php          # Daftar artikel (CRUD modular)
│   │   ├── tambah.php         # Tambah artikel (terproteksi login)
│   │   ├── ubah.php           # Ubah artikel (terproteksi login)
│   │   ├── hapus.php          # Hapus artikel (terproteksi login)
│   │   └── api-demo.php       # Halaman pemanggil REST API menggunakan Fetch/AJAX
│   ├── auth/
│   │   ├── login.php          # Form & proses verifikasi login
│   │   ├── logout.php         # Penghapusan session & cookie sesi
│   │   └── register.php       # Form & proses registrasi akun baru
│   ├── barang/                # Modul CRUD data barang
│   ├── dashboard/             # Modul dashboard pengguna terproteksi
│   ├── kategori/              # Modul CRUD kategori
│   └── profil/                # Modul profil akun dari data session
└── template/
    ├── header.php             # Header HTML utama
    ├── sidebar.php            # Navigasi dinamis berdasarkan status login & role
    └── footer.php             # Penutup elemen <main> dan footer


## Format Request & Response JSON
1. GET /api/artikel.php
Response (200 OK):

JSON
{
  "success": true,
  "data": [
    {
      "id": "5",
      "judul": "Belajar REST API",
      "kategori": "Umum",
      "status": "Publish",
      "isi": "Pertukaran data JSON menggunakan Fetch API.",
      "created_at": "2026-12-16 09:00:00"
    }
  ]
}

2. POST /api/artikel.php
Request Headers: Content-Type: application/json

Request Body:

JSON
{
  "judul": "Judul Artikel Baru",
  "isi": "Isi konten artikel yang dikirim melalui Fetch."
}
Response Sukses (201 Created):

JSON
{
  "success": true,
  "message": "Artikel berhasil ditambahkan",
  "id": 6
}
Response Gagal Validasi (400 Bad Request):

JSON
{
  "success": false,
  "message": "Judul dan isi wajib diisi"
}
Response Tanpa Login (401 Unauthorized):

JSON
{
  "success": false,
  "message": "Silakan login terlebih dahulu"
}

3. PUT /api/artikel.php?id={id}
Request Headers: Content-Type: application/json

Request Body:

JSON
{
  "judul": "Judul Artikel Diperbarui",
  "isi": "Konten artikel setelah diperbarui."
}
Response (200 OK):

JSON
{
  "success": true,
  "message": "Artikel berhasil diperbarui"
}

4. DELETE /api/artikel.php?id={id}
Response (200 OK):

JSON
{
  "success": true,
  "message": "Artikel berhasil dihapus"
}
```


## Praktikum 13: Testing, Debugging, Evaluasi Performa, Usability & Pagination AJAX

Pengujian kualitas, debugging, audit performa, dan evaluasi usability dilakukan pada aplikasi modular **Lab10Web_php_oop** (database `latihan1`, tabel `artikel` dengan primary key `id_artikel`).

### Fitur Tambahan: Pagination & Pencarian AJAX
* **Endpoint API:** `GET /Lab10Web_php_oop/api/artikel-list.php?q=<kata_kunci>&page=<nomor_halaman>`
* **File terkait:**
  * `class/Database.php` (method `getArticlesPaginated`)
  * `api/artikel-list.php` (respons JSON dengan prepared statement)
  * `assets/js/artikel-list.js` (Fetch API, debounce 350 ms, dan `textContent`)
  * `module/artikel/index.php` dan `assets/css/style.css`
* **Cara kerja singkat:**
  * **LIMIT & OFFSET:** Server membatasi hasil per halaman (10 data) menggunakan `OFFSET = (page - 1) * per_page` agar beban respons tetap ringan.
  * **Fetch API:** Browser meminta data JSON ke `api/artikel-list.php` tanpa memuat ulang seluruh halaman dan selalu kembali ke halaman `1` saat kata kunci berubah.
  * **Debounce:** Penundaan `350 ms` setelah pengguna berhenti mengetik sebelum request dikirim agar tidak membebani server.

### Ringkasan Temuan Awal (Praktik C & D)
* **Temuan Debugging (`/barang/index`):** Gambar item *HP Xiaomi Android* gagal dimuat dengan status `404 Not Found` pada `/Lab10Web_php_oop/assets/gambar/hp_xiaomi.jpg` (`1.2 kB`, `20 ms`), tercatat di tab **Network** dan **Console**.
* **Audit Performa Awal (`/barang/index`):** `3 requests`, `7.1 kB transferred`, `10.6 kB resources`, resource terbesar `index` (`5.8 kB`), request terlama `hp_xiaomi.jpg` (`20 ms`), `DOMContentLoaded: 54 ms`, `Finish: 89 ms`.

### Catatan Keamanan Laporan
Password, token sesi, dan data pribadi responden tidak disertakan di dalam repositori maupun screenshot pengujian.