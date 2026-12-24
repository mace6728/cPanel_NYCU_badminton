<?php
/**
 * Image upload for the post editor (TinyMCE). POST a file field named "file"
 * plus the CSRF token; answers JSON {"location": "/uploads/..."} or {"error": "..."}.
 */
define('WEB_ROOT', dirname(__DIR__));
require __DIR__ . '/../../app/bootstrap.php';
require APP_DIR . '/lib/admin.php';

header('Cache-Control: no-store');

if (!csrf_valid($_POST['csrf'] ?? null)) {
    send_json(['csrf' => csrf_token()], 403); // admin.js tries again with this one
}
try {
    send_json(['location' => save_upload($_FILES['file'] ?? [], WEB_ROOT)]);
} catch (RuntimeException $e) {
    send_json(['error' => $e->getMessage()], 400);
}
