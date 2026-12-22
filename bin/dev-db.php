<?php
/**
 * Create a SQLite database for running the site locally:
 *
 *   php bin/dev-db.php [file]        default file: dev.sqlite (gitignored)
 *
 * Same tables as database/schema.sql, plus a few sample posts. Then start the
 * site with DB_DSN=sqlite:dev.sqlite (see README, "Running locally").
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

require __DIR__ . '/../app/bootstrap.php';

$file = $argv[1] ?? ROOT_DIR . '/dev.sqlite';
if (file_exists($file)) {
    unlink($file);
}

$pdo = db_connect("sqlite:$file");
create_sqlite_schema($pdo);

$articles = new ArticleService($pdo);
$articles->create(4, '範例：球隊聚餐', '<p>這是本機測試用的文章。</p>', date('Y-m-d'));
$articles->create(2, '範例：大專盃成績', '<p>男子組第五名、女子組第三名。</p>', date('Y-m-d', strtotime('-7 days')));
$articles->create(1, '範例：一般消息', '<p>練球時間調整。</p>', date('Y-m-d', strtotime('-30 days')));

echo "Created $file\n";
