<?php
require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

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
        $berhasil = $db->updateBarang(
            $id,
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

        $pesan = 'Gagal mengubah data barang.';
    }

    $barang['nama'] = $nama;
    $barang['kategori'] = $kategori;
    $barang['gambar'] = $gambar;
    $barang['harga_beli'] = $harga_beli;
    $barang['harga_jual'] = $harga_jual;
    $barang['stok'] = $stok;
}

$form = new Form('', 'Simpan Perubahan');

$form->addField('nama', 'Nama Barang', 'text', [
    'value' => $barang['nama'],
    'required' => true
]);

$form->addField('kategori', 'Kategori', 'text', [
    'value' => $barang['kategori'],
    'required' => true
]);

$form->addField('gambar', 'Nama File Gambar', 'text', [
    'value' => $barang['gambar'] ?? ''
]);

$form->addField('harga_beli', 'Harga Beli', 'number', [
    'value' => $barang['harga_beli'],
    'min' => 0,
    'required' => true
]);

$form->addField('harga_jual', 'Harga Jual', 'number', [
    'value' => $barang['harga_jual'],
    'min' => 0,
    'required' => true
]);

$form->addField('stok', 'Stok', 'number', [
    'value' => $barang['stok'],
    'min' => 0,
    'required' => true
]);
?>

<section>
    <h2>Ubah Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p><a href="index.php?page=user/list">Batal</a></p>
</section>

<?php $db->close(); ?>