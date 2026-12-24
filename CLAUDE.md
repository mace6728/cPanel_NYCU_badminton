# Notes for AI assistants

Read README.md first: it explains the layout, the common tasks and the CSS building blocks.

- Plain PHP, no framework, no build step, no JS libraries. Keep it that way; cPanel shared hosting
  runs the files as they are.
- Visitor-facing text is Traditional Chinese; code, comments and docs are English.
- Page content that repeats (results, captains, roster) lives in `app/data/*.php`; change data
  there, not markup in the views.
- Views use only classes from `public/css/site.css`; no inline `<style>`/`<script>` (the CSP in
  `public/.htaccess` blocks inline scripts). Escape with `e()`, link files with `asset()`.
- Deploys must never delete files on the server: no `--delete` in `.cpanel.yml` (it once wiped post
  photos). When you remove a file from git, tell the user to delete it on the server too.
- Database changes: add a SQL file to `database/migrations/` with a header explaining it; also
  update `database/schema.sql` and `create_sqlite_schema()` in `app/lib/db.php`.
- Before finishing: `composer test` and `php bin/gallery.php check`; for page changes, run
  `composer serve` and look at the page. For admin changes, also open `/admin/?new` in a browser and
  try writing a post with a photo.
