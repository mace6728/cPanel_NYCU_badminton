<?php
// Every page of the site goes through here (see .htaccess); app/routes.php maps URLs to pages.

// Local `php -S` server only: let it serve real files and folders (css, images, admin/) itself, as Apache does.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if (is_file($file) || is_file("$file/index.php") && $file !== __DIR__ . '/') {
        return false;
    }
}

define('WEB_ROOT', __DIR__);
require __DIR__ . '/../app/bootstrap.php';

handle_request($_SERVER['REQUEST_URI'] ?? '/');
