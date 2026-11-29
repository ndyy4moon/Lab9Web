<?php
require_once __DIR__ . '/helpers/functions.php';

$routes = [
    'barang/list' => __DIR__ . '/modules/barang/list.php',
    'barang/add' => __DIR__ . '/modules/barang/tambah.php',
    'barang/edit' => __DIR__ . '/modules/barang/ubah.php',
    'barang/delete' => __DIR__ . '/modules/barang/hapus.php',
];

$page = $_GET['page'] ?? 'barang/list';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $content = '<h2>404 - Halaman tidak ditemukan</h2>';
} else {
    ob_start();
    require $routes[$page];
    $content = ob_get_clean();
}

require_once __DIR__ . '/views/header.php';

echo $content;

require_once __DIR__ . '/views/footer.php';
?>