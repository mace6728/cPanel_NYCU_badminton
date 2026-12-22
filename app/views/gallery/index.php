<?php
/** /gallery: one card per category (config/albums.php). */
$title = '活動照片';
$hero = ['image' => 'img/competiotion_bg.jpg'];

$cards = [];
foreach (gallery_service()->categories() as $slug => $category) {
    $cards[] = ['cover' => $category['cover'], 'title' => $category['title'], 'href' => "/gallery/$slug"];
}
partial('album_cards', ['cards' => $cards]);
