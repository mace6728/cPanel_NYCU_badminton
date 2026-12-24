// Visitors' pages.
const { test, expect } = require('@playwright/test');

test('every page in the sitemap opens', async ({ request }) => {
    const xml = await (await request.get('/sitemap.xml')).text();
    const paths = [...xml.matchAll(/<loc>https:\/\/[^/<]+([^<]*)<\/loc>/g)].map((m) => m[1] || '/');
    expect(paths.length).toBeGreaterThan(20);
    for (const path of paths) {
        expect((await request.get(path)).status(), path).toBe(200);
    }
});

for (const path of ['/', '/news', '/captains', '/members', '/results/open', '/gallery', '/gallery/meichu/2016']) {
    test(`${path} has no errors or broken images`, async ({ page }) => {
        const problems = [];
        page.on('pageerror', (e) => problems.push(String(e)));
        page.on('console', (m) => m.type() === 'error' && problems.push(m.text()));
        page.on('response', (r) => r.status() >= 400 && problems.push(`${r.status()} ${r.url()}`));
        await page.goto(path);
        // Load the lazy images too, then look for any that failed.
        await page.evaluate(() => Promise.all([...document.images].map((img) => {
            img.loading = 'eager';
            return img.decode().catch(() => {});
        })));
        const broken = await page.evaluate(() => [...document.images].filter((i) => i.getAttribute('src') && !i.naturalWidth).map((i) => i.src));
        expect(broken).toEqual([]);
        expect(problems).toEqual([]);
    });
}

test('wrong addresses get the 404 page', async ({ request }) => {
    expect((await request.get('/no-such-page')).status()).toBe(404);
});
