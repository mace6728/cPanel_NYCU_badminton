<?php /** Admin: every post, with search and a category filter (admin.js). */ ?>
    <div class="page-head">
        <h1>文章管理 <small><?= count($rows) ?> 篇</small></h1>
        <a class="btn btn-primary" href="./?new">＋ 發表新文章</a>
    </div>

<?php if ($warning): ?>
    <p class="flash flash-error"><?= e($warning) ?></p>
<?php endif; ?>

    <div class="toolbar">
        <input type="search" id="search" placeholder="搜尋標題…" aria-label="搜尋標題">
        <div class="chips" id="chips">
            <button type="button" class="chip is-active" data-cat="">全部</button>
<?php foreach ($categories as $cat): ?>
            <button type="button" class="chip" data-cat="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></button>
<?php endforeach; ?>
        </div>
    </div>

<?php if (!$rows): ?>
    <p class="empty">還沒有任何文章，<a href="./?new">發表第一篇</a></p>
<?php else: ?>
    <div class="table-wrap">
        <table class="list">
            <thead><tr><th>日期</th><th>類別</th><th>標題</th><th class="col-actions">操作</th></tr></thead>
            <tbody id="rows">
<?php foreach ($rows as $row): ?>
                <tr data-cat="<?= e($row['category_slug']) ?>" data-title="<?= e(mb_strtolower($row['heading'])) ?>">
                    <td class="nowrap"><?= e(substr((string) $row['date'], 0, 10)) ?></td>
                    <td><span class="badge badge-<?= e($row['category_slug']) ?>"><?= e($row['category']) ?></span></td>
                    <td><a href="./?edit=<?= (int) $row['id'] ?>"><?= e($row['heading']) ?></a></td>
                    <td class="col-actions">
                        <a class="btn btn-small" href="/news/<?= (int) $row['id'] ?>" target="_blank" rel="noopener">檢視</a>
                        <a class="btn btn-small" href="./?edit=<?= (int) $row['id'] ?>">編輯</a>
                        <form method="post" class="inline" data-confirm="確定要刪除「<?= e($row['heading']) ?>」嗎？此操作無法復原">
                            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button class="btn btn-small btn-danger">刪除</button>
                        </form>
                    </td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="empty" id="no-match" hidden>沒有符合的文章</p>
<?php endif; ?>
