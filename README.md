# Aplikasi Pengelolaan Data Barang — PHP OOP

Aplikasi pengelolaan data barang berbasis web yang dikembangkan menggunakan PHP dengan konsep Object-Oriented Programming (OOP) dan database MySQL.

Proyek ini merupakan pengembangan dari praktikum sebelumnya dan mencakup fitur autentikasi, CRUD data barang, pencarian, pagination, AJAX, serta API JSON.

## Fitur Aplikasi

- **Autentikasi pengguna:** registrasi, login, dan logout.
- **CRUD data barang:** menambah, menampilkan, mengubah, dan menghapus data barang.
- **Pencarian barang:** mencari berdasarkan nama atau kategori.
- **Pagination:** membagi daftar barang menjadi beberapa halaman.
- **AJAX:** memuat data barang tanpa memuat ulang seluruh halaman.
- **REST-style API:** menyediakan data barang dalam format JSON.
- **Keamanan akses:** membatasi akses halaman tertentu bagi pengguna yang belum login.
- **Prepared Statement:** membantu melindungi query database dari SQL Injection.

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Fetch API
- Bootstrap
- XAMPP
- Visual Studio Code

## Persyaratan

Sebelum menjalankan aplikasi, pastikan sudah tersedia:

- XAMPP atau lingkungan server PHP dan MySQL lainnya.
- Browser seperti Google Chrome.
- Visual Studio Code atau editor kode lainnya.

## Cara Menjalankan Aplikasi

1. Clone atau unduh repository ini.
2. Letakkan folder proyek di dalam direktori `htdocs` XAMPP.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buat database sesuai konfigurasi aplikasi.
5. Sesuaikan konfigurasi database pada file `config.php`.
6. Pastikan tabel yang dibutuhkan sudah tersedia di database.
7. Buka browser dan akses:

   ```text
   http://localhost/Lab10_php_oop/
   ```

## Database

Aplikasi menggunakan database MySQL.

Database yang digunakan dalam proyek:

- `latihan1` — menyimpan data barang.
- `latihan_oop` — digunakan untuk kebutuhan autentikasi dan pengelolaan pengguna.

Sesuaikan nama database, username, password, dan host dengan konfigurasi MySQL lokal.

## API Barang

Aplikasi menyediakan endpoint untuk mengambil data barang dalam format JSON.

**Endpoint:**

```text
http://localhost/Lab10_php_oop/api/barang-list.php
```

**Parameter yang tersedia:**

| Parameter | Keterangan |
|---|---|
| `page` | Nomor halaman |
| `keyword` | Kata kunci pencarian nama atau kategori |

**Contoh penggunaan:**

```text
http://localhost/Lab10_php_oop/api/barang-list.php?page=1
```

```text
http://localhost/Lab10_php_oop/api/barang-list.php?page=1&keyword=Samsung
```

## Pengujian

Pengujian aplikasi mencakup:

- Pengujian fungsional fitur aplikasi.
- Pengujian pencarian dan pagination.
- Pengujian API dan AJAX.
- Pengujian keamanan tampilan input.
- Debugging dan perbaikan akses setelah logout.
- Evaluasi performa menggunakan Chrome Lighthouse.
- Pengujian usability.

## Praktikum 13

Praktikum 13 berfokus pada Testing, Debugging, Evaluasi Performa, dan Usability.

Laporan lengkap hasil pengujian, dokumentasi perbaikan, hasil evaluasi performa, serta usability disusun dalam dokumen terpisah.

---

**Repository:** Lab10_php_oop  
**Branch:** `praktikum-13`