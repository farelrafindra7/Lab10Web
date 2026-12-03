<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database('barang');
$barangList = $db->getAllBarang();
?>

<section>
    <h2>Data Barang</h2>

    <p>
        <a href="index.php?page=user/add">+ Tambah Barang</a>
    </p>

    <?php if (!empty($barangList)): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($barangList as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= e($row['nama']); ?></td>
                        <td><?= e($row['kategori']); ?></td>
                        <td><?= formatRupiah((float) $row['harga_beli']); ?></td>
                        <td><?= formatRupiah((float) $row['harga_jual']); ?></td>
                        <td><?= e((string) $row['stok']); ?></td>
                        <td>
                            <a href="index.php?page=user/edit&id=<?= (int) $row['id_barang']; ?>">Ubah</a>
                            |
                            <a href="index.php?page=user/delete&id=<?= (int) $row['id_barang']; ?>">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Belum ada data barang.</p>
    <?php endif; ?>
</section>

<?php
$db->close();
?>