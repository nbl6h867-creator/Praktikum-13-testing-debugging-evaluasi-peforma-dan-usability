<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $keyword = trim($_GET['q'] ?? '');
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;
    $perPage = 10;

    $db = new Database();
    $result = $db->getArticlesPaginated($keyword, $page, $perPage);
    $db->close();

    echo json_encode([
        'success' => true,
        'data' => $result['items'],
        'pagination' => $result['pagination']
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ], JSON_UNESCAPED_UNICODE);
}