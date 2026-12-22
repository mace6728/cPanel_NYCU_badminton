<?php
/** /sitemap.xml: every page in app/routes.php, plus each news post and album. */
$layout = false;
header('Content-Type: application/xml; charset=utf-8');

// Fixed paths only: patterns with a group or an escape (like this page's own) are skipped.
$urls = array_filter(array_keys(require APP_DIR . '/routes.php'), fn($p) => strpbrk($p, '(\\') === false);
foreach (article_service()->list() as $row) {
    $urls[] = '/news/' . $row['id'];
}
$gallery = gallery_service();
foreach (array_keys($gallery->categories()) as $slug) {
    $urls[] = "/gallery/$slug";
}
foreach (array_keys($gallery->albums()) as $slug) {
    $urls[] = "/gallery/$slug";
}

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($urls as $url) {
    echo '  <url><loc>', e(SITE_URL . $url), "</loc></url>\n";
}
echo "</urlset>\n";
