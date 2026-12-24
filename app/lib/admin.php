<?php
/**
 * The admin (public/admin/): list, write, edit and delete news posts, and
 * upload images into them.
 *
 * Who may use it is decided by Apache, not here: public/admin/.htaccess asks
 * for a password (HTTP Basic Auth, set up in cPanel's "Directory Privacy").
 * Because the browser re-sends that password by itself, every write also
 * needs the CSRF token from the session, so another site can't post here.
 */

const UPLOAD_DIR = 'uploads';                    // under the web root; not in git
const UPLOAD_MAX_BYTES = 10 * 1024 * 1024;        // public/.user.ini has the same limit
const UPLOAD_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];

function admin_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Strict',
            'cookie_secure'   => ($_SERVER['HTTPS'] ?? 'off') !== 'off',
            'use_strict_mode' => true,
        ]);
    }
}

function csrf_token(): string
{
    admin_session();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    admin_session();

    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/** Answer a request from admin.js with JSON and stop. */
function send_json(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode((object) $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function flash(string $type, string $message): void
{
    admin_session();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    admin_session();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Check a submitted post form and return the clean values.
 * Throws RuntimeException with a message for the admin when something is wrong.
 *
 * @return array{category_id:int, heading:string, content:string, date:string}
 */
function validate_article(array $post, array $categoryIds): array
{
    $article = [
        'category_id' => (int) ($post['category_id'] ?? 0),
        'heading'     => trim($post['heading'] ?? ''),
        'content'     => $post['content'] ?? '',
        'date'        => trim($post['date'] ?? '') ?: date('Y-m-d'),
    ];

    if (!in_array($article['category_id'], $categoryIds, true)) {
        throw new RuntimeException('請選擇有效的類別');
    }
    if ($article['heading'] === '') {
        throw new RuntimeException('標題不能為空');
    }
    if (mb_strlen($article['heading']) > 255) {
        throw new RuntimeException('標題不能超過 255 個字');
    }
    // A post may be only a picture or a video, but not empty.
    if (trim(strip_tags($article['content'], '<img><iframe><video>')) === '') {
        throw new RuntimeException('內文不能為空');
    }
    $d = DateTime::createFromFormat('!Y-m-d', $article['date']);
    if ($d === false || $d->format('Y-m-d') !== $article['date']) {
        throw new RuntimeException('日期格式需為 yyyy-mm-dd');
    }

    return $article;
}

/**
 * Save an uploaded image under uploads/<year>/<month>/ with a random name and
 * return its URL path. Only real JPEG/PNG/GIF/WebP images are accepted; the
 * file's own name and type claims are ignored. Big photos were already scaled
 * down in the browser (admin.js).
 */
function save_upload(array $file, string $webRoot): string
{
    if (($file['error'] ?? null) === UPLOAD_ERR_INI_SIZE) {
        throw new RuntimeException('圖片不能超過 10 MB');
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('上傳失敗，請再試一次');
    }
    if ($file['size'] > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('圖片不能超過 10 MB');
    }
    $info = getimagesize($file['tmp_name']);
    if ($info === false || !isset(UPLOAD_TYPES[$info[2]])) {
        throw new RuntimeException('只能上傳 JPG、PNG、GIF 或 WebP 圖片');
    }

    $dir = UPLOAD_DIR . '/' . date('Y/m');
    if (!is_dir("$webRoot/$dir") && !mkdir("$webRoot/$dir", 0755, true)) {
        throw new RuntimeException('無法建立上傳資料夾');
    }
    $path = $dir . '/' . bin2hex(random_bytes(8)) . '.' . UPLOAD_TYPES[$info[2]];

    if (!move_uploaded_file($file['tmp_name'], "$webRoot/$path")) {
        throw new RuntimeException('無法儲存圖片');
    }

    return '/' . $path;
}

/**
 * A warning when the nightly backup (bin/backup.php) has stopped working, or null.
 * Its error mails go to a cPanel mailbox that nobody reads, so the admin says it.
 */
function backup_warning(string $dir): ?string
{
    $newest = max([0, ...array_map('filemtime', glob("$dir/*.sql.gz"))]);
    if ($newest > time() - 3 * 86400) {
        return null;
    }

    return '自動備份已經停止' . ($newest ? '，最後一次是 ' . date('Y-m-d', $newest) : '') . '。請通知網站維護人員。';
}

// Anything unexpected (say, the database is down): log it and say so, instead of a blank page.
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo '<!DOCTYPE html><meta charset="utf-8"><title>網站後台</title><p>網站暫時出了點問題，請過幾分鐘再重新整理。</p>';
});
