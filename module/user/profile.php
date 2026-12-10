<?php
$user = Auth::user();
?>

<h2>Profil Pengguna</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <td><?= htmlspecialchars((string) $user["id"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>

    <tr>
        <th>Nama</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>

    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>

    <tr>
        <th>Role</th>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
</table>

<br>

<a href="index.php?page=dashboard/index">Kembali ke Dashboard</a>