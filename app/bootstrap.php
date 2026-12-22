<?php
/**
 * Loaded first by every entry point: public/index.php, public/admin/index.php,
 * bin/*.php and the tests.
 *
 * On the server app/ and config/ sit next to public_html, never inside it, so
 * nothing here can be requested over the web.
 */
declare(strict_types=1);

const APP_DIR = __DIR__;
const ROOT_DIR = __DIR__ . '/..';
const SITE_URL = 'https://badminton.club.nycu.edu.tw';

// The web root. Entry points in public/ define it as their own folder (it is
// public_html on the server); everything else uses the repository's public/.
if (!defined('WEB_ROOT')) {
    define('WEB_ROOT', ROOT_DIR . '/public');
}

mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Taipei');

require APP_DIR . '/lib/helpers.php';
require APP_DIR . '/lib/db.php';
require APP_DIR . '/lib/router.php';
require APP_DIR . '/lib/ArticleService.php';
require APP_DIR . '/lib/GalleryService.php';
