# Praktikum 11 — PHP Authentication dan Session Management

## 1. Deskripsi Proyek

Praktikum 11 merupakan pengembangan dari proyek Praktikum 10, yaitu aplikasi pengelolaan data barang menggunakan PHP OOP dan MySQL.

Pada praktikum ini ditambahkan fitur autentikasi dan manajemen session, meliputi:

- Registrasi pengguna.
- Login dan logout.
- Penyimpanan password menggunakan password hashing.
- Manajemen session pengguna.
- Pembatasan akses halaman berdasarkan status login.
- Hak akses berdasarkan role (`user` dan `admin`).

## 2. Teknologi yang Digunakan

- PHP
- MySQL
- XAMPP
- phpMyAdmin
- HTML
- GitHub

## 3. Konfigurasi Database

Aplikasi menggunakan dua database sesuai konfigurasi pada `config.php`:

**Database pengguna:**
- Nama database: `latihan_oop`
- Host: `localhost`
- Username: `root`
- Password: kosong (default XAMPP)
- Digunakan untuk menyimpan data pengguna dan autentikasi.

**Database barang:**
- Nama database: `latihan1`
- Digunakan untuk menyimpan data barang dari Praktikum 10.

## 4. Perubahan Skema Tabel Users

Pada Praktikum 11, tabel `users` di database `latihan_oop` dikembangkan dengan menambahkan dua kolom:

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | Kolom lama | Identitas pengguna |
| nama | Kolom lama | Nama pengguna |
| email | Kolom lama | Email pengguna |
| password_hash | VARCHAR(255) | Password yang sudah di-hash |
| role | VARCHAR(20) | Hak akses pengguna |

SQL yang digunakan:

```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Password disimpan menggunakan fungsi `password_hash()` dan diverifikasi menggunakan `password_verify()`.

## 5. Daftar Route

| Route | Fungsi |
|---|---|
| `?page=dashboard` | Dashboard lama |
| `?page=profil` | Profil lama |
| `?page=kontak` | Halaman kontak |
| `?page=auth/register` | Registrasi pengguna |
| `?page=auth/login` | Login pengguna |
| `?page=auth/logout` | Logout pengguna |
| `?page=dashboard/index` | Dashboard pengguna |
| `?page=user/profile` | Profil pengguna |
| `?page=user/list` | Daftar barang |
| `?page=user/add` | Tambah barang |
| `?page=user/edit` | Edit barang |
| `?page=user/delete` | Hapus barang |
| `?page=admin/manage` | Halaman pengelolaan admin |

## 6. Akun Pengujian

Pengujian autentikasi dilakukan menggunakan akun yang didaftarkan melalui halaman registrasi aplikasi.

| Keterangan | Nilai |
|---|---|
| Nama akun | Akun pengujian |
| Email | Tidak dicantumkan |
| Role | user dan admin |
| Password | Tidak dicantumkan |

Password asli tidak disertakan dalam dokumentasi demi keamanan.

## 7. Langkah Menjalankan Aplikasi

1. Instal dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Letakkan folder proyek `lab10_php_oop` di dalam folder `htdocs`.
4. Buka phpMyAdmin.
5. Buat atau impor database `latihan_oop` dan `latihan1`.
6. Pastikan tabel `users` memiliki kolom `password_hash` dan `role`.
7. Sesuaikan konfigurasi database pada `config.php`.
8. Buka aplikasi melalui browser:

   `http://localhost/lab10_php_oop/`

9. Lakukan registrasi akun baru.
10. Login menggunakan akun yang sudah terdaftar.

## 8. Pengujian Aplikasi

Pengujian yang dilakukan meliputi:

1. Registrasi pengguna berhasil.
2. Password berhasil disimpan dalam bentuk hash.
3. Login pengguna berhasil.
4. Session tetap aktif setelah halaman di-refresh.
5. Logout berhasil menghapus session.
6. Pengguna yang belum login ditolak ketika membuka halaman yang dilindungi.
7. Admin dapat membuka halaman pengelolaan admin.
8. Pengguna dengan role `user` ditolak ketika mencoba membuka halaman admin.

## 9. Kendala dan Solusi

### Kendala 1 — Login tidak berhasil

**Masalah:** Pada percobaan login awal, aplikasi menampilkan pesan email atau password tidak sesuai.

**Solusi:** Dilakukan pemeriksaan terhadap hasil pencarian pengguna melalui `findUserByEmail()` dan verifikasi password menggunakan `password_verify()`. Setelah melakukan percobaan dengan akun pengujian baru, proses login berhasil.

### Kendala 2 — Penyesuaian sistem routing

**Masalah:** Proyek Praktikum 10 menggunakan routing berbasis parameter `?page=`, sehingga route autentikasi harus disesuaikan dengan sistem yang sudah ada.

**Solusi:** Menambahkan route autentikasi, dashboard, profil pengguna, dan admin ke dalam whitelist routing pada `index.php`.

## 10. Kesimpulan

Praktikum 11 berhasil mengembangkan aplikasi Praktikum 10 dengan menambahkan sistem autentikasi dan manajemen session. Aplikasi telah diuji untuk proses registrasi, login, logout, perlindungan halaman, serta pembatasan hak akses berdasarkan role pengguna.