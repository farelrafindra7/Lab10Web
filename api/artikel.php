<?php
session_start();

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = new Database('barang');

    // GET: Mengambil data barang
    if ($method === 'GET') {

        $data = $db->getAllBarang();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        $db->close();
        exit;
    }

    // POST: Menambahkan data barang
    if ($method === 'POST') {

        // Memeriksa apakah pengguna sudah login
        if (!isset($_SESSION['user'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);

            $db->close();
            exit;
        }

        // Membaca data JSON dari browser
        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);

            $db->close();
            exit;
        }

        $nama = trim($input['nama'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $harga_beli = $input['harga_beli'] ?? '';
        $harga_jual = $input['harga_jual'] ?? '';
        $stok = $input['stok'] ?? '';

        // Validasi input
        if (
            $nama === '' ||
            $kategori === '' ||
            !is_numeric($harga_beli) ||
            !is_numeric($harga_jual) ||
            !filter_var($stok, FILTER_VALIDATE_INT) && $stok !== 0 && $stok !== '0' ||
            $harga_beli < 0 ||
            $harga_jual < 0 ||
            $stok < 0
        ) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Data barang tidak valid atau belum lengkap'
            ]);

            $db->close();
            exit;
        }

        // Menyimpan data barang
        $berhasil = $db->insertBarangAPI(
            $nama,
            $kategori,
            (float) $harga_beli,
            (float) $harga_jual,
            (int) $stok
        );

        if ($berhasil) {
            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan'
            ]);
        } else {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan barang'
            ]);
        }

        $db->close();
        exit;
    }

    // Method selain GET dan POST ditolak
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

    $db->close();

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}