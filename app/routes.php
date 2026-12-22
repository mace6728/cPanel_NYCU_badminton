<?php
/**
 * Every public URL of the site: path => view under app/views/.
 *
 * A path may hold regex groups; what they capture reaches the view as
 * $params (list of strings). Paths have no trailing slash; the router strips
 * one from requests, so /team/ also works. Add a page: create the view, add a
 * line here, and (if it belongs in the menu) an entry in app/data/nav.php.
 */
return [
    '/'                         => 'home',
    '/news'                     => 'news/index',
    '/news/(\d+)'               => 'news/show',

    '/team'                     => 'pages/team',
    '/coaches'                  => 'pages/coaches',
    '/captains'                 => 'pages/captains',
    '/members'                  => 'pages/members',

    '/results/open'             => 'pages/results-open',
    '/results/general'          => 'pages/results-general',

    '/jinzhu'                   => 'pages/jinzhu',
    '/jinzhu/results'           => 'pages/jinzhu-results',
    '/windcup'                  => 'pages/windcup',
    '/windcup/results'          => 'pages/windcup-results',

    '/hall-of-fame'             => 'pages/hall-of-fame',

    '/alumni'                   => 'pages/alumni',
    '/alumni/organization'      => 'pages/alumni-organization',
    '/alumni/presidents'        => 'pages/alumni-presidents',

    '/gallery'                  => 'gallery/index',
    '/gallery/([A-Za-z0-9_-]+)' => 'gallery/category',
    '/gallery/([A-Za-z0-9_-]+/[A-Za-z0-9_-]+)' => 'gallery/album',

    '/contact'                  => 'pages/contact',

    '/sitemap\.xml'             => 'sitemap',
];
