<aside class="sidebar">
    <nav>

        <?php if (Auth::check()): ?>

            <a href="index.php?page=dashboard/index">Dashboard</a>

            <a href="index.php?page=user/profile">Profil Saya</a>

            <a href="index.php?page=kontak">Kontak</a>

            <a href="index.php?page=user/list">Data Barang</a>

            <a href="index.php?page=user/add">Tambah Barang</a>

            <?php if (Auth::user()["role"] === "admin"): ?>
                <a href="index.php?page=admin/manage">
                    Pengelolaan Admin
                </a>
            <?php endif; ?>

            <a href="index.php?page=auth/logout">Logout</a>

        <?php else: ?>

            <a href="index.php?page=dashboard">Dashboard</a>

            <a href="index.php?page=profil">Profil</a>

            <a href="index.php?page=kontak">Kontak</a>

            <a href="index.php?page=auth/login">Login</a>

            <a href="index.php?page=auth/register">Registrasi</a>

        <?php endif; ?>

    </nav>
</aside>