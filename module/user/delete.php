<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database('barang');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID barang tidak valid.');
}

$barang = $db->getBarangById($id);

if (!$barang) {
    http_response_code(404);
    exit('Data barang tidak ditemukan.');
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($db->deleteBarang($id)) {
        $db->close();
        header('Location: index.php?page=user/list');
        exit;
    }

    $pesan = 'Gagal menghapus data barang.';
}
?>

<section>
    <h2>Hapus Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <p>
        Apakah kamu yakin ingin menghapus barang
        <strong><?= e($barang['nama']); ?></strong>?
    </p>

    <form method="POST" onsubmit="return konfirmasiHapus();">
        <button type="submit">Ya, Hapus</button>
        <a href="index.php?page=user/list">Batal</a>
    </form>
</section>

<?php
$db->close();
?>