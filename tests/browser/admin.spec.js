// The news admin, used the way the team manager uses it.
const { test, expect } = require('@playwright/test');
const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const PHOTO = path.join(__dirname, '../../public/img/index.jpg');
const inServer = (script) => execFileSync('docker', ['compose', 'exec', '-T', 'web', 'bash', '-ec', script], { cwd: __dirname, encoding: 'utf8' });
const isSave = (request) => request.method() === 'POST' && !request.url().includes('upload.php');

test.use({ httpCredentials: { username: 'tester', password: 'tester' } });

/** Opens the editor; returns the frame that holds the text. */
async function openEditor(page, address = '/admin/?new') {
    await page.goto(address);
    const body = page.frameLocator('.tox-edit-area__iframe').locator('body');
    await expect(body).toBeVisible({ timeout: 20000 });
    return body;
}

/** Adds a photo with the image button, like a person would. */
async function addPhoto(page, photo = PHOTO) {
    await page.locator('.tox-tbtn[data-mce-name="image"]').click();
    const chooser = page.waitForEvent('filechooser');
    await page.locator('.tox-dialog .tox-browse-url').click();
    await (await chooser).setFiles(photo);
    await expect(page.locator('.tox-dialog .tox-control-wrap input, .tox-dialog .tox-form__controls-h-stack input').first()).toHaveValue(/^\/uploads\//, { timeout: 15000 });
    await page.locator('.tox-dialog__footer .tox-button:not(.tox-button--secondary)').click();
}

const save = (page) => page.getByRole('button', { name: '儲存', exact: true }).click();
const row = (page, title) => page.locator('#rows tr', { hasText: title });

test('write, read, edit and delete a post with a photo', async ({ page }) => {
    const title = `測試文章 ${Date.now()}`;
    const body = await openEditor(page);
    await page.locator('#heading').fill(title);
    await body.fill('第一段文字');
    await addPhoto(page);
    await save(page);
    await expect(page.locator('.flash-success')).toHaveText('文章已發表');

    // Visitors see it, photo included.
    const edit = await row(page, title).locator('a[href*="edit="]').first().getAttribute('href');
    const id = edit.match(/\d+/)[0];
    await page.goto(`/news/${id}`);
    await expect(page.getByText('第一段文字')).toBeVisible();
    const photo = page.locator('img[src^="/uploads/"]');
    await photo.scrollIntoViewIfNeeded();
    await expect.poll(() => photo.evaluate((i) => i.naturalWidth)).toBeGreaterThan(0);
    const url = await photo.getAttribute('src');

    // Another deploy keeps the photo, and the backup has the photo and the post.
    inServer('deploy; php bin/backup.php /home/badadmin');
    expect((await page.request.get(url)).status()).toBe(200);
    inServer(`test -s "/home/badadmin/backups/files${url}"; zcat /home/badadmin/backups/db/*.sql.gz | grep -q "${title}"`);

    const again = await openEditor(page, `/admin/?edit=${id}`);
    await expect(again).toContainText('第一段文字');
    await again.press('Control+End');
    await again.pressSequentially('補充說明');
    await save(page);
    await expect(page.locator('.flash-success')).toHaveText('文章已更新');
    await page.goto(`/news/${id}`);
    await expect(page.getByText('補充說明')).toBeVisible();
    await expect(page.locator('img[src^="/uploads/"]')).toHaveCount(1);

    await page.goto(`/admin/?edit=${id}`);
    page.on('dialog', (d) => d.accept());
    await page.getByRole('button', { name: '刪除', exact: true }).click();
    await expect(page.locator('.flash-success')).toHaveText('文章已刪除');
    await expect(row(page, title)).toHaveCount(0);
});

test('works although the school\'s proxy fails requests with 421', async ({ page }) => {
    // The first tries for the editor, the upload and the save are all refused.
    const failures = {};
    await page.route(/editor\.js|\/admin\//, async (route) => {
        const request = route.request();
        const kind = request.url().match(/editor\.js|upload\.php/)?.[0] ?? (isSave(request) ? 'save' : null);
        if (kind && (failures[kind] = (failures[kind] ?? 0) + 1) <= 3) {
            return route.fulfill({ status: 421, contentType: 'text/html', body: '421 Misdirected Request' });
        }
        return route.continue();
    });
    const title = `代理測試 ${Date.now()}`;
    const body = await openEditor(page);
    await page.locator('#heading').fill(title);
    await body.fill('內文');
    await addPhoto(page);
    await save(page);
    await expect(page.locator('.flash-success')).toHaveText('文章已發表');
    await expect(row(page, title)).toHaveCount(1); // saved once, not once per try
    expect(failures).toEqual({ 'editor.js': 4, 'upload.php': 4, save: 4 });
});

test('a failed save keeps the text, and a closed tab leaves a draft', async ({ page }) => {
    const title = `草稿測試 ${Date.now()}`;
    let body = await openEditor(page);
    await page.locator('#heading').fill(title);
    await body.fill('不能不見的內文');

    await page.route('**/admin/', (route) => (isSave(route.request()) ? route.abort() : route.continue()));
    await save(page);
    await expect(page.locator('#editor-message')).toContainText('儲存失敗');
    await expect(body).toContainText('不能不見的內文');
    await page.unroute('**/admin/');

    page.on('dialog', (d) => d.accept()); // "leave this page?"
    body = await openEditor(page);
    await expect(page.locator('#heading')).toHaveValue('');
    await page.getByRole('button', { name: '還原草稿' }).click();
    await expect(page.locator('#heading')).toHaveValue(title);
    await expect(body).toContainText('不能不見的內文');
    await save(page);
    await expect(row(page, title)).toHaveCount(1);

    // Once saved, the draft is gone.
    await openEditor(page);
    await expect(page.locator('#draft-bar')).toBeHidden();
});

test('a big sideways phone photo is uploaded small and upright', async ({ page }) => {
    // A 3.5 MB landscape photo, marked "turn 90 degrees" the way phones do it (EXIF orientation 6).
    const photo = fs.readFileSync(path.join(__dirname, '../../public/img/players-ori.jpg'));
    const exif = Buffer.from('ffe100224578696600004d4d002a00000008000101120003000000010006000000000000', 'hex');
    await openEditor(page);
    await addPhoto(page, { name: 'IMG_0001.jpg', mimeType: 'image/jpeg', buffer: Buffer.concat([photo.subarray(0, 2), exif, photo.subarray(2)]) });
    const size = await page.frameLocator('.tox-edit-area__iframe').locator('img').evaluate(async (img) => {
        await img.decode();
        return [img.naturalWidth, img.naturalHeight];
    });
    expect(size[1]).toBe(1920);
    expect(size[0]).toBeLessThan(1920);
});

test('saving still works after the session ended', async ({ page, context }) => {
    const title = `久放測試 ${Date.now()}`;
    const body = await openEditor(page);
    await page.locator('#heading').fill(title);
    await body.fill('寫了很久');
    await context.clearCookies();
    await addPhoto(page);
    await context.clearCookies();
    await save(page);
    await expect(row(page, title)).toHaveCount(1);
});

test('photos that belong to another website are refused', async ({ page }) => {
    await openEditor(page);
    await page.locator('#heading').fill('外站照片');
    await page.evaluate(() => window.tinymce.activeEditor.setContent('<p><img src="https://example.com/a.jpg"></p>'));
    await save(page);
    await expect(page.locator('#editor-message')).toContainText('別的網站');
});

test('mistakes are explained without leaving the page', async ({ page }) => {
    await openEditor(page);
    await page.locator('#heading').fill('沒有內文');
    await save(page);
    await expect(page.locator('#editor-message')).toHaveText('內文不能為空');
    await expect(page.locator('#heading')).toHaveValue('沒有內文');
});

test('without the password there is no admin', async ({ playwright, baseURL }) => {
    const visitor = await playwright.request.newContext({ baseURL, ignoreHTTPSErrors: true, httpCredentials: undefined });
    for (const address of ['/admin/', '/admin/?new', '/admin/upload.php']) {
        expect((await visitor.get(address)).status(), address).toBe(401);
    }
});

test('the backup can be restored', async () => {
    inServer(`php bin/backup.php /home/badadmin
        php -r '
            $c = require "/home/badadmin/config/db.php";
            $count = fn ($p) => $p->query("SELECT COUNT(*), COALESCE(SUM(CRC32(CONCAT(heading, content))), 0) FROM article")->fetch(PDO::FETCH_NUM);
            $live = $count(new PDO($c["dsn"], $c["user"], $c["password"]));
            $root = new PDO("mysql:host=db;charset=utf8mb4", "root", "test");
            $root->exec("DROP DATABASE IF EXISTS restored; CREATE DATABASE restored; USE restored");
            $root = new PDO("mysql:host=db;dbname=restored;charset=utf8mb4", "root", "test");
            $files = glob("/home/badadmin/backups/db/*.sql.gz");
            $root->exec(gzdecode(file_get_contents(end($files))));
            $root = new PDO("mysql:host=db;dbname=restored;charset=utf8mb4", "root", "test");
            exit($live == $count($root) ? 0 : 1);
        '`);
});
