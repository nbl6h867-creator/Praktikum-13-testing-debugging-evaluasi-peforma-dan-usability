<?php
ob_start();
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    // Modul Auth & Dashboard
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index" => __DIR__ . "/module/profil/index.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",

    // Modul CRUD Praktikum 10
    "barang/index"     => __DIR__ . "/module/barang/index.php",
    "barang/tambah"    => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"      => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"     => __DIR__ . "/module/barang/hapus.php",
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "kategori/index"   => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah"  => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"    => __DIR__ . "/module/kategori/ubah.php",
];

$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "admin/kelola",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "kategori/tambah",
    "kategori/ubah",
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Rute <strong>" . htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') . "</strong> tidak terdaftar dalam sistem.</p>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();