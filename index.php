<?php
ob_start();

require_once __DIR__ . '/helpers/functions.php';

$routes = [
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'profil' => __DIR__ . '/views/profil.php',
    'kontak' => __DIR__ . '/views/kontak.php',
    'user/list' => __DIR__ . '/module/user/list.php',
    'user/add' => __DIR__ . '/module/user/add.php',
    'user/edit' => __DIR__ . '/module/user/edit.php',
    'user/delete' => __DIR__ . '/module/user/delete.php',
];

$page = $_GET['page'] ?? 'dashboard';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

require_once __DIR__ . '/template/header.php';
require $contentFile;
require_once __DIR__ . '/template/footer.php';

?>