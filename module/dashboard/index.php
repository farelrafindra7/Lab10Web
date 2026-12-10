<?php
$user = Auth::user();
?>

<h2>Dashboard Pengguna</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>!
</p>

<h3>Informasi Akun</h3>

<p>
    Nama: <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
</p>

<a href="index.php?page=auth/logout">Logout</a>