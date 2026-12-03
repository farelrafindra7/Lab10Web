<?php
$contohHarga = 150000;
$contohDiskon = hitungDiskon($contohHarga, 10);
$contohEmail = 'mahasiswa@example.com';
$contohTeks = 'Aplikasi pengelolaan data barang menggunakan PHP Modular';
?>

<section>
    <h2>Dashboard</h2>

    <p>
        Selamat datang di aplikasi Lab10 PHP OOP. 
        Aplikasi ini merupakan pengembangan dari Praktikum 9 dengan menerapkan konsep OOP dan struktur modular.
    </p>

    <h3>Menu Aplikasi</h3>

    <ul>
        <li>Melihat data barang</li>
        <li>Menambahkan data barang</li>
        <li>Mengubah data barang</li>
        <li>Menghapus data barang</li>
    </ul>

    <p>
        Silakan gunakan menu navigasi untuk mengelola data barang.
    </p>

    <hr>

    <h3>Contoh Penggunaan Helper Function</h3>

    <p>
        Harga contoh:
        <?= formatRupiah($contohHarga); ?>
    </p>

    <p>
        Diskon 10%:
        <?= formatRupiah($contohDiskon); ?>
    </p>

    <p>
        Validasi email:
        <?= validasiEmail($contohEmail) ? 'Email valid' : 'Email tidak valid'; ?>
    </p>

    <p>
        Ringkasan teks:
        <?= e(ringkasTeks($contohTeks, 30)); ?>
    </p>
</section>