# Praktikum 12 – Integrasi API dan Web Dinamis

## 1. Deskripsi
Praktikum ini merupakan pengembangan dari proyek Praktikum 10 dan Praktikum 11 dengan menambahkan integrasi API dan JavaScript Fetch untuk mengambil serta mengirim data secara dinamis.

## 2. Struktur File
File yang ditambahkan:
- `api/artikel.php` – Endpoint API untuk mengambil dan menambahkan data barang.
- `module/artikel/api-demo.php` – Halaman untuk menampilkan data dari API.
- `assets/js/artikel-api.js` – JavaScript Fetch untuk mengambil dan menampilkan data.

## 3. URL Endpoint API
Alamat endpoint:

`http://localhost/Lab10_php_oop/api/artikel.php`

## 4. Method API

### GET
Digunakan untuk mengambil seluruh data barang dari tabel `data_barang`.

Contoh respons:
```json
{
  "success": true,
  "data": [
    {
      "id_barang": "3",
      "nama": "HP OPPO Android (tes)",
      "kategori": "Elektronik",
      "harga_jual": "2300000",
      "stok": "5"
    }
  ]
}
```

### POST
Digunakan untuk menambahkan barang baru ke database.

Format request JSON:
```json
{
  "nama": "HP Vivo Android",
  "kategori": "Elektronik",
  "harga_beli": 1500000,
  "harga_jual": 1900000,
  "stok": 5
}
```

Contoh respons berhasil:
```json
{
  "success": true,
  "message": "Barang berhasil ditambahkan"
}
```

## 5. Autentikasi
Method POST memerlukan pengguna untuk login terlebih dahulu.

Autentikasi menggunakan PHP Session dengan pemeriksaan:

`$_SESSION['user']`

Jika pengguna belum login, API memberikan HTTP 401 Unauthorized.

Method GET dapat digunakan tanpa login.

## 6. Format Respons dan HTTP Status

| Status | Keterangan |
|---|---|
| 200 | GET berhasil |
| 201 | Data berhasil ditambahkan |
| 400 | Format JSON atau input tidak valid |
| 401 | Pengguna belum login |
| 405 | Method tidak diizinkan |
| 500 | Terjadi kesalahan server |

Respons API menggunakan format JSON dengan header `Content-Type: application/json`.

## 7. Cara Menjalankan Aplikasi
1. Jalankan Apache dan MySQL melalui XAMPP.
2. Pastikan database `latihan1` tersedia.
3. Pastikan tabel `data_barang` sudah tersedia dan berisi data.
4. Letakkan proyek di folder `htdocs` dengan nama `Lab10_php_oop`.
5. Buka browser.
6. Akses halaman:

`http://localhost/Lab10_php_oop/index.php?page=artikel/api-demo`

7. Halaman akan mengambil data barang dari API menggunakan JavaScript Fetch.

Untuk mengakses fitur POST, pengguna harus login terlebih dahulu.

## 8. Kendala dan Langkah Debugging

Beberapa kendala yang ditemukan selama pengerjaan:

1. **Kesalahan URL endpoint**
   - Penyebab: Nama folder proyek pada URL tidak sesuai.
   - Solusi: Menyesuaikan URL menjadi `/Lab10_php_oop/`.

2. **Parse Error pada Database.php**
   - Penyebab: Kesalahan penempatan kurung kurawal dan potongan kode yang tertinggal.
   - Solusi: Memperbaiki susunan fungsi dan struktur class Database.

3. **Pengambilan data API**
   - Pemeriksaan dilakukan dengan membuka URL endpoint secara langsung.
   - Hasilnya menunjukkan data barang berhasil ditampilkan dalam format JSON.

4. **Fetch JavaScript**
   - Pemeriksaan dilakukan melalui halaman pemanggil API.
   - Data barang berhasil ditampilkan pada halaman aplikasi.

## 9. Kesimpulan
Integrasi API dan JavaScript Fetch berhasil diterapkan pada proyek Praktikum 10–11. API dapat mengambil data barang dari database dan menampilkannya secara dinamis pada halaman aplikasi. Endpoint POST juga telah dibuat dengan validasi input dan autentikasi menggunakan PHP Session.