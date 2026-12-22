<?php
/** /gallery/<category>: one card per album in the category. */
$category = gallery_service()->category($params[0]) ?? throw new NotFound();

$title = $category['title'] . '照片';
$hero = ['image' => 'img/competiotion_bg.jpg'];

$cards = [];
foreach ($category['albums'] ?? [] as $name => $album) {
    $cards[] = ['cover' => $album['cover'], 'title' => $album['card'] ?? $album['title'], 'href' => "/gallery/{$params[0]}/$name"];
}
?>
        <p class="container"><a href="/gallery">← 所有相簿</a></p>
<?php partial('album_cards', ['cards' => $cards]);
