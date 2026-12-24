<?php /** Admin: write or edit one post. $article['id'] is 0 for a new post. */ ?>
    <div class="page-head">
        <h1><?= (int) $article['id'] === 0 ? '發表新文章' : '編輯文章' ?></h1>
        <a class="btn" href="./">← 返回列表</a>
    </div>

    <div class="flash draft-bar" id="draft-bar" hidden>
        <span>這台電腦上有這篇文章還沒儲存的草稿。</span>
        <button class="btn btn-small" type="button" id="draft-restore">還原草稿</button>
        <button class="btn btn-small" type="button" id="draft-discard">捨棄</button>
    </div>

    <form method="post" class="card editor" id="editor-form" data-editor="<?= e(asset('editor/editor.js')) ?>">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">

        <fieldset class="field">
            <legend>類別</legend>
            <div class="segmented">
<?php foreach ($categories as $cat): ?>
                <label>
                    <input type="radio" name="category_id" value="<?= (int) $cat['id'] ?>"<?= (int) $article['category_id'] === (int) $cat['id'] ? ' checked' : '' ?>>
                    <span><?= e($cat['name']) ?></span>
                </label>
<?php endforeach; ?>
            </div>
        </fieldset>

        <div class="row">
            <div class="field grow">
                <label for="heading">標題</label>
                <input type="text" id="heading" name="heading" value="<?= e($article['heading']) ?>" maxlength="255" required autofocus>
            </div>
            <div class="field">
                <label for="date">日期</label>
                <input type="date" id="date" name="date" value="<?= e($article['date']) ?>" required>
            </div>
        </div>

        <div class="field">
            <label for="content">內文</label>
            <p class="hint">插入圖片：按工具列的圖片按鈕，再按「瀏覽」選擇電腦上的照片，或直接把照片拖進內文。照片會存到網站的 uploads 資料夾。</p>
            <textarea id="content" name="content" rows="16"><?= e($article['content']) ?></textarea>
        </div>

        <p class="flash flash-error" id="editor-message" role="status" hidden></p>
        <div class="actions">
            <button class="btn btn-primary" type="submit">儲存</button>
            <a class="btn" href="./">取消</a>
        </div>
    </form>

<?php if ((int) $article['id'] !== 0): ?>
    <form method="post" class="danger-zone" data-confirm="確定要刪除這篇文章嗎？此操作無法復原">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
        <span>刪除這篇文章</span>
        <button class="btn btn-danger">刪除</button>
    </form>
<?php endif; ?>
