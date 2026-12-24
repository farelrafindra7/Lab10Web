<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    $keyword = trim($_GET['keyword'] ?? '');

    $limit = 5;
    $page = max(1, $page);
    $offset = ($page - 1) * $limit;

    $db = new Database('barang');

    $totalData = $db->countBarang($keyword);
    $totalPages = (int) ceil($totalData / $limit);

    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
        $offset = ($page - 1) * $limit;
    }

    $data = $db->getBarangPagination(
        $keyword,
        $limit,
        $offset
    );

    echo json_encode([
        'success' => true,
        'data' => $data,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_data' => $totalData,
            'limit' => $limit
        ]
    ]);

    $db->close();

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.'
    ]);
}