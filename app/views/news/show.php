<?php
/** /news/<id>: one post on its own page, for sharing a link. */
$row = article_service()->find((int) $params[0]) ?? throw new NotFound();

$title = $row['heading'];
$description = mb_substr(trim(preg_replace('/\s+/u', ' ', strip_tags($row['content']))), 0, 150);
$hero = ['heading' => '最新消息'];
?>
        <article class="narrow">
            <header class="article-head">
                <div class="news-meta">
                    <span class="category category-<?= e($row['category_slug']) ?>"><?= e($row['category']) ?></span>
                    <span class="news-date"><?= e(substr((string) $row['date'], 0, 10)) ?></span>
                </div>
                <h1><?= e($row['heading']) ?></h1>
            </header>
            <div class="prose">
                <?= harden_external_links($row['content']) ?>
            </div>
            <p><a href="/news">← 所有消息</a></p>
        </article>
