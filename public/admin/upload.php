<?php
/**
 * Image upload for the post editor (TinyMCE). POST a file field named "file"
 * plus the CSRF token; answers JSON {"location": "/uploads/..."} or {"error": "..."}.
 */
define('WEB_ROOT', dirname(__DIR__));
require __DIR__ . '/../../app/bootstrap.php';
require APP_DIR . '/lib/admin.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        throw new RuntimeException('頁面已過期，請重新整理後再試一次');
    }
    echo json_encode(['location' => save_upload($_FILES['file'] ?? [], WEB_ROOT)]);
} catch (RuntimeException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
