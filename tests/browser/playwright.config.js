const { defineConfig } = require('@playwright/test');

module.exports = defineConfig({
    testDir: '.',
    timeout: 60000,
    retries: 0,
    use: {
        channel: 'chrome', // the installed Google Chrome
        baseURL: 'https://localhost:8443',
        ignoreHTTPSErrors: true, // the test server's own certificate
        screenshot: 'only-on-failure',
    },
    outputDir: 'test-results',
});
