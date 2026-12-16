<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$allowedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $allowedMethods, true)) {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Proteksi autentikasi untuk semua method yang mengubah data (POST, PUT, PATCH, DELETE)
if ($method !== 'GET') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

try {
    $db = new Database();

    // 1. GET: Membaca seluruh daftar artikel
    if ($method === 'GET') {
        $data = $db->getAllArticles();
        $db->close();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 2. POST: Menambahkan artikel baru
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = $_POST;
        }

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            $db->close();
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $newId = $db->createArticle($judul, $isi);
        $db->close();

        if ($newId !== false) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $newId
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // Validasi parameter query ?id= untuk PUT, PATCH, dan DELETE
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        $db->close();
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID artikel tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!$db->articleExists($id)) {
        $db->close();
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Artikel tidak ditemukan'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 3. PUT / PATCH: Memperbarui artikel berdasarkan ID
    if ($method === 'PUT' || $method === 'PATCH') {
        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            $db->close();
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $updated = $db->updateArticle($id, $judul, $isi);
        $db->close();

        if ($updated) {
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // 4. DELETE: Menghapus artikel berdasarkan ID
    if ($method === 'DELETE') {
        $deleted = $db->deleteArticle($id);
        $db->close();

        if ($deleted) {
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ], JSON_UNESCAPED_UNICODE);
}