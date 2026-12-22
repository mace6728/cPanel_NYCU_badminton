<?php
/** Grid of cover cards. Expects $cards: list of ['cover' => web-root path, 'title', 'href']. */
?>
        <div class="container grid" style="--min: 300px">
<?php foreach ($cards as $card): ?>
            <a class="album-card card" href="<?= e($card['href']) ?>">
                <img src="<?= e(asset($card['cover'])) ?>" alt="" loading="lazy">
                <span><?= e($card['title']) ?></span>
            </a>
<?php endforeach; ?>
        </div>
