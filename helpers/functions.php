<?php

// Mengubah angka menjadi format Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Menghitung nominal diskon
function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

// Memvalidasi alamat email
function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Membatasi panjang teks
function ringkasTeks(string $teks, int $maksimal = 50): string {
    if (strlen($teks) > $maksimal) {
        return substr($teks, 0, $maksimal) . '...';
    }

    return $teks;
}

// Mengamankan teks sebelum ditampilkan ke HTML
function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

?>