<?php
/**
 * The frame around every public page. Gets $content from render() and the
 * variables the view set ($title, $description, $hero, $scripts, $styles).
 */
$siteName = '國立陽明交通大學羽球隊 NYCU Badminton';
$hero = ($hero ?? []) + ['image' => 'img/index.jpg', 'heading' => $title, 'subheading' => 'NYCU Badminton', 'tall' => false];
$description ??= "國立陽明交通大學羽球隊（交大羽球隊）官方網站 · NYCU Badminton · $title";
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title === $siteName ? '' : "$title | ") . $siteName) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:image" content="<?= e(SITE_URL . asset($hero['image'])) ?>">
    <link rel="icon" href="<?= e(asset('img/badIcon.png')) ?>">
    <?php // The hero photo is a CSS background, which browsers find late; it is usually the largest thing on screen. ?>
    <link rel="preload" as="image" href="<?= e(asset($hero['image'])) ?>" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@300;400;500;700&display=swap">
    <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php foreach ($styles ?? [] as $style): ?>
    <link rel="stylesheet" href="<?= e(asset($style)) ?>">
<?php endforeach; ?>
</head>
<body>
<?php partial('nav', ['path' => $path ?? '/']); ?>

    <header class="hero<?= $hero['tall'] ? ' hero-tall' : '' ?>" style="background-image: url('<?= e(asset($hero['image'])) ?>')">
        <div class="hero-text">
            <h1><?= e($hero['heading']) ?></h1>
            <hr>
            <p><?= e($hero['subheading']) ?></p>
        </div>
    </header>

    <main>
<?= $content ?>
    </main>

    <footer class="site-footer">
        <a class="social" href="https://www.facebook.com/p/%E4%BA%A4%E9%80%9A%E5%A4%A7%E5%AD%B8%E7%BE%BD%E7%90%83%E9%9A%8A-NCTU_Badminton-100054456520532/" aria-label="Facebook">
            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.5 1.6-1.5h1.7V4.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1v2.4H7.6V14h2.8v8h3.1z"/></svg>
        </a>
        <p>NYCU Badminton <?= date('Y') ?> · <a href="/admin/">管理後台</a></p>
    </footer>

    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
