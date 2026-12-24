<?php
session_start();
ob_start();

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

$routes = [
    // Route lama Praktikum 10
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'profil' => __DIR__ . '/views/profil.php',
    'kontak' => __DIR__ . '/views/kontak.php',

    'user/list' => __DIR__ . '/module/user/list.php',
    'user/add' => __DIR__ . '/module/user/add.php',
    'user/edit' => __DIR__ . '/module/user/edit.php',
    'user/delete' => __DIR__ . '/module/user/delete.php',

    // Route baru Praktikum 11
    'auth/register' => __DIR__ . '/module/auth/register.php',
    'auth/login' => __DIR__ . '/module/auth/login.php',
    'auth/logout' => __DIR__ . '/module/auth/logout.php',
    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',
    'user/profile' => __DIR__ . '/module/user/profile.php',
    'admin/manage' => __DIR__ . '/module/admin/manage.php',

    // Route baru Praktikum 12
    'artikel/api-demo' => __DIR__ . '/module/artikel/api-demo.php',

    // Route baru Praktikum 13
    'barang/ajax-list' => __DIR__ . '/module/barang/ajax-list.php',
];

// Mengambil halaman dari URL
$page = $_GET['page'] ?? 'dashboard';

// Halaman yang wajib login
$protectedRoutes = [
    'dashboard/index',
    'user/list',
    'user/add',
    'user/edit',
    'user/delete',
    'user/profile'
];

// Memeriksa hak akses
if (in_array($page, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Memeriksa hak akses admin
if ($page === 'admin/manage') {
    Auth::requireRole('admin');
}

// Memeriksa whitelist routing
if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

// Menampilkan template
require_once __DIR__ . '/template/header.php';
require $contentFile;
require_once __DIR__ . '/template/footer.php';
?>