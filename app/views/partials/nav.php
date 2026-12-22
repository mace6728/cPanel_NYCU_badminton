<?php
/**
 * Site menu, built from app/data/nav.php. $path is the current URL path; its
 * link (and the group holding it) get aria-current / is-current.
 */
$isCurrent = static fn(string $href): bool => $href === rtrim($path, '/');
?>
    <nav class="navbar" id="navbar">
        <a class="brand" href="/">陽明交大羽球隊</a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-menu" aria-label="選單">
            <span></span><span></span><span></span>
        </button>
        <ul class="nav-menu" id="nav-menu">
<?php foreach (data('nav') as $item): ?>
<?php if (isset($item['items'])): ?>
<?php $groupCurrent = (bool) array_filter($item['items'], fn($link) => $isCurrent($link['href'])); ?>
            <li class="has-menu<?= $groupCurrent ? ' is-current' : '' ?>">
                <button type="button" aria-expanded="false"><?= e($item['label']) ?><span class="caret"></span></button>
                <ul>
<?php foreach ($item['items'] as $link): ?>
                    <li><a href="<?= e($link['href']) ?>"<?= $isCurrent($link['href']) ? ' aria-current="page"' : '' ?>><?= e($link['label']) ?></a></li>
<?php endforeach; ?>
                </ul>
            </li>
<?php else: ?>
            <li><a href="<?= e($item['href']) ?>"<?= $isCurrent($item['href']) ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
        </ul>
    </nav>
