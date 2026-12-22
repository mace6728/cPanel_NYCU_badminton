<?php
/**
 * Small functions used by the views and entry points.
 */

/** Thrown by a view (or the router) to answer 404 instead. */
class NotFound extends RuntimeException
{
}

/** Escape text for HTML output. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * URL of a file under the web root, e.g. asset('img/team.jpg').
 * Each path segment is percent-encoded, so names with spaces or Chinese work.
 * css/js files get ?v=<mtime>, so browsers fetch a new copy after each deploy.
 */
function asset(string $path): string
{
    $url = '/' . implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));
    if (preg_match('/\.(css|js)$/', $path) && is_file(WEB_ROOT . '/' . $path)) {
        $url .= '?v=' . filemtime(WEB_ROOT . '/' . $path);
    }

    return $url;
}

/**
 * Render a page: run app/views/<view>.php, then wrap its output in the layout.
 *
 * A view prints its content and may set these for the layout:
 *   $title        page name for <title> and the hero heading (required)
 *   $description  meta description (defaults to the site's)
 *   $hero         ['image' => 'img/x.jpg', 'heading' => ..., 'subheading' => ...];
 *                 heading defaults to $title, subheading to "NYCU Badminton"
 *   $scripts      extra script paths under the web root, e.g. ['js/gallery.js']
 *   $styles       extra stylesheet paths under the web root
 *   $layout       set to false to print the view's output alone (e.g. XML)
 */
function render(string $view, array $vars = []): void
{
    extract($vars);
    ob_start();
    try {
        require APP_DIR . "/views/$view.php";
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }
    $content = ob_get_clean();
    if (($layout ?? true) === false) {
        echo $content;
        return;
    }
    require APP_DIR . '/views/layout.php';
}

/** Render a partial from app/views/partials/ with the given variables. */
function partial(string $name, array $vars = []): void
{
    extract($vars);
    require APP_DIR . "/views/partials/$name.php";
}

/** Load a data file from app/data/. */
function data(string $name): array
{
    return require APP_DIR . "/data/$name.php";
}

function article_service(): ArticleService
{
    return new ArticleService(db());
}

function gallery_service(): GalleryService
{
    return new GalleryService(require ROOT_DIR . '/config/albums.php', WEB_ROOT);
}

/**
 * Prepares stored post HTML for output: safe external links, and images that
 * only download when they come into view (posts are collapsed on the home and
 * news pages, so their photos would otherwise slow down the page header).
 */
function post_html(string $html): string
{
    $html = preg_replace('/<img\b(?![^>]*\bloading=)/i', '<img loading="lazy"', $html);

    return harden_external_links($html);
}

/**
 * Article HTML is written by the admin in TinyMCE and printed as-is. This only
 * adds rel="noopener noreferrer" to every target="_blank" link, which stops the
 * opened page from controlling this tab.
 */
function harden_external_links(string $html): string
{
    if (stripos($html, '_blank') === false) {
        return $html;
    }

    return preg_replace_callback('/<a\b[^>]*>/i', static function (array $m): string {
        $tag = $m[0];
        if (!preg_match('/\btarget\s*=\s*(?:"\s*_blank\s*"|\'\s*_blank\s*\'|_blank(?=[\s>\/]))/i', $tag)) {
            return $tag;
        }

        if (preg_match('/\brel\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>"\']+))/i', $tag, $rel, PREG_OFFSET_CAPTURE)) {
            $existing = ($rel[1][0] ?? '') . ($rel[2][0] ?? '') . ($rel[3][0] ?? '');
            $tokens = preg_split('/\s+/', strtolower(trim($existing)), -1, PREG_SPLIT_NO_EMPTY);
            $merged = implode(' ', array_unique(array_merge($tokens, ['noopener', 'noreferrer'])));

            return substr($tag, 0, $rel[0][1]) . 'rel="' . $merged . '"' . substr($tag, $rel[0][1] + strlen($rel[0][0]));
        }

        return preg_replace('/\s*\/?>$/', ' rel="noopener noreferrer"$0', $tag, 1);
    }, $html);
}
