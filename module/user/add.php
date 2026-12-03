<?php
require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$db = new Database('barang');
$pesan = '';

$nama = '';
$kategori = '';
$gambar = '';
$harga_beli = '';
$harga_jual = '';
$stok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $gambar = trim($_POST['gambar'] ?? '');
    $harga_beli = $_POST['harga_beli'] ?? '';
    $harga_jual = $_POST['harga_jual'] ?? '';
    $stok = $_POST['stok'] ?? '';

    if (
        $nama === '' ||
        $kategori === '' ||
        !is_numeric($harga_beli) ||
        !is_numeric($harga_jual) ||
        !ctype_digit((string) $stok) ||
        (float) $harga_beli < 0 ||
        (float) $harga_jual < 0
    ) {
        $pesan = 'Mohon isi semua data dengan benar.';
    } else {
        $berhasil = $db->insertBarang(
            $nama,
            $kategori,
            $gambar,
            (float) $harga_beli,
            (float) $harga_jual,
            (int) $stok
        );

        if ($berhasil) {
            $db->close();
            header('Location: index.php?page=user/list');
            exit;
        }

        $pesan = 'Gagal menambahkan barang.';
    }
}

$form = new Form('', 'Simpan Barang');

$form->addField('nama', 'Nama Barang', 'text', [
    'value' => $nama,
    'required' => true
]);

$form->addField('kategori', 'Kategori', 'text', [
    'value' => $kategori,
    'required' => true
]);

$form->addField('gambar', 'Nama File Gambar', 'text', [
    'value' => $gambar
]);

$form->addField('harga_beli', 'Harga Beli', 'number', [
    'value' => $harga_beli,
    'min' => 0,
    'required' => true
]);

$form->addField('harga_jual', 'Harga Jual', 'number', [
    'value' => $harga_jual,
    'min' => 0,
    'required' => true
]);

$form->addField('stok', 'Stok', 'number', [
    'value' => $stok,
    'min' => 0,
    'required' => true
]);
?>

<section>
    <h2>Tambah Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p><a href="index.php?page=user/list">Batal</a></p>
</section>

<?php $db->close(); ?>