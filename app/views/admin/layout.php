<?php
/** Admin page frame. Set up by public/admin/index.php: $page ('list' or 'edit'), $flash, $csrf, $categories, … */
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="<?= e($csrf) ?>">
    <title>羽球隊網站後台</title>
    <link rel="stylesheet" href="<?= e(asset('admin/admin.css')) ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="./">陽明交大羽球隊 <span>後台管理</span></a>
    <a class="topbar-link" href="/" target="_blank" rel="noopener">檢視網站 ↗</a>
</header>

<main class="wrap">
<?php if ($flash): ?>
    <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
<?php require __DIR__ . "/$page.php"; ?>
</main>

<?php if ($page === 'edit'): ?>
<script src="<?= e(asset('tinymce/js/tinymce/tinymce.min.js')) ?>"></script>
<?php endif; ?>
<script src="<?= e(asset('admin/admin.js')) ?>"></script>
</body>
</html>
