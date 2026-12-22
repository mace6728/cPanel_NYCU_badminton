<?php
/** One expandable news post. Expects $row (an ArticleService row). */
?>
            <details class="news-item collapsible">
                <summary>
                    <div class="news-meta">
                        <span class="category category-<?= e($row['category_slug']) ?>"><?= e($row['category']) ?></span>
                        <span class="news-date"><?= e(substr((string) $row['date'], 0, 10)) ?></span>
                    </div>
                    <?= e($row['heading']) ?><span class="chevron"></span>
                </summary>
                <div class="news-body prose">
                    <?= harden_external_links($row['content']) ?>
                    <p class="news-link"><a href="/news/<?= (int) $row['id'] ?>">單獨開啟這篇</a></p>
                </div>
            </details>
