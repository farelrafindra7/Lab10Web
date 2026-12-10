<?php
$user = Auth::user();
?>

<h2>Halaman Pengelolaan Admin</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.
</p>

<p>Anda memiliki hak akses sebagai Admin.</p>

<p>
    Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
</p>

<a href="index.php?page=dashboard/index">Kembali ke Dashboard</a>