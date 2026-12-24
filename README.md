# NYCU Badminton Website

The website of the NYCU badminton club (國立陽明交通大學羽球隊), https://badminton.club.nycu.edu.tw.
Plain PHP 8 and MySQL on cPanel shared hosting: no framework, no build step, no JavaScript libraries.

## How it fits together

```text
app/                    PHP code; deployed next to public_html, never web-reachable
  bootstrap.php         loaded first by every entry point
  routes.php            every URL of the site -> the view that answers it
  lib/                  helpers.php (render, e, asset…), router.php, db.php,
                        ArticleService.php (news), GalleryService.php (albums),
                        admin.php (admin checks, CSRF, image uploads)
  views/                layout.php (frame of every page), partials/, pages/,
                        news/, gallery/, errors/, admin/
  data/                 page content kept as PHP arrays (menu, results, captains, roster…)
config/                 db.php (+ db.local.php with the password), albums.php
public/                 the web root (public_html on the server)
  index.php             front controller: every page request goes through it
  .htaccess             sends requests to index.php; HTTPS; security headers
  css/site.css          the only stylesheet
  js/site.js            the only script (menu, tabs, photo lightbox)
  admin/                news admin (password-protected by .htaccess)
  img/                  site images and the photo albums (one folder per album)
  uploads/              images uploaded from the admin (never in git, so back them up)
  editor/               the admin's text editor (built by bin/build-editor.sh)
database/               schema.sql (fresh install) and migrations/ (run by hand)
bin/                    command-line tools: gallery.php, dev-db.php, backup.php, build-editor.sh
tests/Unit/             PHPUnit tests
tests/browser/          tests that use the site in a real browser
```

A request for `/results/open` reaches `public/index.php` (via `.htaccess`), which looks the path up in
`app/routes.php` and renders `app/views/pages/results-open.php` inside `app/views/layout.php`.

## Common tasks

**Post news.** Use the admin at `/admin/` (it asks for the admin password). To put a photo in a post,
click the image button in the editor toolbar and "瀏覽" to pick a file, or drag the photo into the
text. It is saved to `public_html/uploads/<year>/<month>/` after the browser scales it down to 1920px.
Use this rather than cPanel's File Manager: a file put into `img/` by hand is overwritten if git has
one with the same name.

**Update a results/roster/captains page.** The content is in `app/data/<page>.php` as a PHP array;
each file says at the top how to add an entry. Photos go in the folder that file names, under
`public/img/`.

**Change text on a page.** Edit its view in `app/views/pages/`. `app/routes.php` says which view
answers which URL.

**Add a page.** Create `app/views/pages/<name>.php` (copy `contact.php`), add its URL to
`app/routes.php`, and if it belongs in the menu, to `app/data/nav.php`.

**Photo albums.** `config/albums.php` lists categories and albums; an album shows every image
file in its folder, in natural filename order (`2.jpg` before `10.jpg`). Album URLs are
`/gallery/<category>/<album>`.
- Add photos: copy them into the album's folder, then `php bin/gallery.php thumbs` (needs PHP's
  GD extension; run locally and commit the thumbnails). Photos without a thumbnail still work.
- Hide a photo: add its file name to the album's `exclude` list.
- Add an album: add an entry to its category in `config/albums.php`.
- Check: `php bin/gallery.php check`.

## Page building blocks

Views use only the classes in `public/css/site.css` (no inline `<style>` or `<script>`):

| Class | Use |
| --- | --- |
| `.container`, `.narrow` | page width (1170px), text width (780px) |
| `.grid` (+ `style="--min: 260px"`), `.grid-2` | card grids, two columns |
| `.prose` | long text: paragraphs, lists, images |
| `.card`, `.card-body` | white box with shadow |
| `<details class="collapsible">` + `<span class="chevron">` | expand/collapse, no JS |
| `.result-card` (`.female`, `.open`) + `.roster` | 比賽戰績 cards |
| `.person` | photo card (captains, players) |
| `.table`, `.table-wrap`, `.table.male`/`.female`, `.is-captain` | tables |
| `.tabs` > `.tab-list` > `button[data-tab]` + `.tab-panel` | tabs (site.js) |
| `.section-title`, `.button`, `.notice`, `.muted`, `.center`, `.right` | misc |

A view sets `$title` (and optionally `$hero = ['image' => 'img/…', 'heading' => …]`) and prints its
content. Escape text with `e()`; write file URLs with `asset('img/…')`, which also encodes Chinese
file names.

## Running locally

Needs PHP 8.1+ with pdo_sqlite (and GD for thumbnails). Locally the site uses SQLite instead of MySQL:

```bash
composer install
```

```bash
php bin/dev-db.php
```

```bash
composer serve
```

Then open http://127.0.0.1:8000 (the admin is at /admin/, without a password locally).
`composer serve` runs `DB_DSN=sqlite:$PWD/dev.sqlite php -S 127.0.0.1:8000 -t public public/index.php`.

## Tests

- `composer test`: quick PHPUnit tests.
- `cd tests/browser && npm install && npm test`: opens the pages and writes posts with photos in Google
  Chrome, against a copy of the live server (Apache, MySQL and `.cpanel.yml`, in Docker). The server
  stays up at https://localhost:8443 (admin: tester / tester); stop it with `docker compose down`.

GitHub runs both on every push. **Deploy only when the commit has a green tick.**

## Deployment

cPanel's Git deployment runs `.cpanel.yml` on "Deploy HEAD Commit":

- `public/` is copied to `/home/badadmin/public_html/`.
- `app/` is copied to `/home/badadmin/app/`, `config/` to `/home/badadmin/config/` (both outside the
  web root).

A deploy **never deletes files** on the server; it only adds and updates them. So when you remove a
file from git, also delete it on the server with cPanel's File Manager. This matters most for `.php`
files under `public/`, which would otherwise keep running.

**Admin editor.** TinyMCE, joined into one file, `public/editor/editor.js`. To update it or change its
plugins, use `bin/build-editor.sh`. `public/admin/admin.js` loads it, keeps drafts in the browser, and
repeats requests that get "421 Misdirected Request", which the school's proxy randomly answers.

**Backups.** A cPanel cron job runs `bin/backup.php` every night. It saves the database and every photo
that isn't in git to `/home/badadmin/backups/`; the file's header explains what is kept. That is the same
server, so download the folder (File Manager > Compress > Download) every semester and keep it elsewhere.
To restore: import a `db/*.sql.gz` in phpMyAdmin, and copy `files/` back into `public_html/`.

**Database password.** `config/db.local.php` holds it (copy `config/db.local.php.example`). It is
gitignored and the deploy never touches it; on the server it must be at
`/home/badadmin/config/db.local.php`. A `DB_PASSWORD` environment variable, if the host sets one,
takes priority.

**Database changes** are SQL files in `database/migrations/`, run by hand in phpMyAdmin (back up
the `article` table first; each file explains itself).

**Admin password.** `public/admin/.htaccess` points at the password file cPanel creates under
"Directory Privacy". Don't remove it without another protection in place.
