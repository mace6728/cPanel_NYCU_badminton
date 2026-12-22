<?php
/** /news and /news?category=<slug>: every post, newest first, optionally one category. */
$articles = article_service();
$categories = $articles->categories();
$current = $_GET['category'] ?? null;
if ($current !== null && !in_array($current, array_column($categories, 'slug'), true)) {
    throw new NotFound();
}

$title = '所有消息';
$posts = $articles->list($current);
?>
        <div class="container">
            <nav class="filter" aria-label="消息類別">
                <a href="/news"<?= $current === null ? ' aria-current="page"' : '' ?>>全部</a>
<?php foreach ($categories as $category): ?>
                <a href="/news?category=<?= e($category['slug']) ?>"<?= $current === $category['slug'] ? ' aria-current="page"' : '' ?>><?= e($category['name']) ?></a>
<?php endforeach; ?>
            </nav>

<?php if ($posts === []): ?>
            <p class="muted">目前沒有消息</p>
<?php else: ?>
            <div class="news-list">
<?php foreach ($posts as $row) {
    partial('news_item', ['row' => $row]);
} ?>
            </div>
<?php endif; ?>
        </div>
