<?php
/** /gallery/<category>/<album>: the album's photos; js/site.js opens them in a lightbox. */
$gallery = gallery_service();
$album = $gallery->album($params[0]) ?? throw new NotFound();
$category = $gallery->category($album['category']);

$title = $album['title'];
$description = "國立陽明交通大學羽球隊 · {$album['title']}照片";
$hero = ['image' => 'img/competiotion_bg.jpg'];
$photos = $gallery->photos($album['slug']);
?>
        <div class="container">
            <p><a href="/gallery/<?= e($album['category']) ?>">← <?= e($category['title']) ?>照片</a></p>
<?php if ($photos === []): ?>
            <p class="muted">目前沒有照片</p>
<?php else: ?>
            <div class="photos">
<?php foreach ($photos as $photo): ?>
                <a href="<?= e(asset($photo['src'])) ?>"><img src="<?= e(asset($photo['thumb'])) ?>" alt="" loading="lazy"></a>
<?php endforeach; ?>
            </div>
<?php endif; ?>
        </div>
