<?php
/**
 * Admin: news posts.
 *
 *   /admin/              list of posts
 *   /admin/?new          editor, blank
 *   /admin/?edit=ID      editor for one post
 *   POST action=save|delete, then redirect back with a message
 *                        (with ajax=1, as admin.js saves: answer JSON {} or {"error": "..."})
 *   The session ends after 24 idle minutes. admin.js then gets {"csrf": "..."}, a new
 *   token to send again with; another site can't read that answer.
 *
 * Password protection comes from .htaccess in this folder; see app/lib/admin.php.
 */
define('WEB_ROOT', dirname(__DIR__));
require __DIR__ . '/../../app/bootstrap.php';
require APP_DIR . '/lib/admin.php';

header('Cache-Control: no-store');
admin_session();

$articles = article_service();
$categories = $articles->categories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $back = './';

    if (isset($_POST['ajax']) && !csrf_valid($_POST['csrf'] ?? null)) {
        send_json(['csrf' => csrf_token()], 403);
    }
    try {
        if (!csrf_valid($_POST['csrf'] ?? null)) {
            throw new RuntimeException('頁面已過期，請重新整理後再試一次');
        }
        if (($action === 'delete' && $id < 1) || ($id > 0 && $articles->find($id) === null)) {
            throw new RuntimeException('找不到這篇文章');
        }

        if ($action === 'delete') {
            $articles->delete($id);
            flash('success', '文章已刪除');
        } elseif ($action === 'save') {
            $back = $id > 0 ? "./?edit=$id" : './?new';
            $a = validate_article($_POST, array_map('intval', array_column($categories, 'id')));
            if ($id > 0) {
                $articles->update($id, $a['category_id'], $a['heading'], $a['content'], $a['date']);
                flash('success', '文章已更新');
            } else {
                $articles->create($a['category_id'], $a['heading'], $a['content'], $a['date']);
                flash('success', '文章已發表');
            }
            $back = './';
        }
    } catch (PDOException $e) { // before RuntimeException, its parent class
        error_log('admin: ' . $e->getMessage());
        flash('error', '資料庫錯誤，請稍後再試');
        $_SESSION['draft'] = $action === 'save' ? $_POST : null; // keep what was typed
    } catch (RuntimeException $e) {
        flash('error', $e->getMessage());
        $_SESSION['draft'] = $action === 'save' ? $_POST : null;
    }

    if (isset($_POST['ajax'])) {
        $error = $_SESSION['flash']['type'] === 'error' ? take_flash()['message'] : null;
        unset($_SESSION['draft']); // the page still has what was typed
        send_json($error === null ? [] : ['error' => $error]);
    }
    header("Location: $back", true, 303);
    exit;
}

$view = [
    'flash'      => take_flash(),
    'csrf'       => csrf_token(),
    'categories' => $categories,
];

if (isset($_GET['new']) || isset($_GET['edit'])) {
    $article = ['id' => 0, 'category_id' => $categories[0]['id'], 'heading' => '', 'content' => '', 'date' => date('Y-m-d')];
    if (isset($_GET['edit'])) {
        $found = $articles->find((int) $_GET['edit']);
        if ($found === null) {
            flash('error', '找不到這篇文章');
            header('Location: ./', true, 303);
            exit;
        }
        $article = array_merge($article, $found, ['date' => substr((string) $found['date'], 0, 10)]);
    }
    // After a failed save, show what was typed instead of losing it.
    $article = array_merge($article, array_intersect_key($_SESSION['draft'] ?? [], $article));
    unset($_SESSION['draft']);

    $view['article'] = $article;
    $page = 'edit';
} else {
    unset($_SESSION['draft']);
    $view['rows'] = $articles->list();
    $view['warning'] = backup_warning(ROOT_DIR . '/backups/db');
    $page = 'list';
}

extract($view);
require APP_DIR . '/views/admin/layout.php';
