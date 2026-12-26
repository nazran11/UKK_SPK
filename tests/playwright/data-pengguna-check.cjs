const { chromium } = require('playwright');
const fs = require('fs');

(async () => {
  const browser = await chromium.launch({ headless: true });
  const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
  const consoleErrors = [];
  const failedRequests = [];

  page.on('console', message => {
    if (message.type() === 'error') consoleErrors.push(message.text());
  });
  page.on('requestfailed', request => failedRequests.push(`${request.method()} ${request.url()}`));

  await page.goto('http://127.0.0.1:8003/login', { waitUntil: 'networkidle' });
  await page.fill('#u', process.env.PLAYWRIGHT_ADMIN_LOGIN || 'admin');
  await page.fill('#p', process.env.PLAYWRIGHT_ADMIN_PASSWORD || 'Password123');
  await page.getByRole('button', { name: 'Masuk' }).click();
  await page.waitForURL(/admin\/dashboard/, { timeout: 15000 });

  await page.goto('http://127.0.0.1:8003/admin/data-pengguna', { waitUntil: 'networkidle' });

  const results = {};
  for (const viewport of [
    { name: 'desktop', width: 1440, height: 900 },
    { name: 'laptop', width: 1366, height: 768 },
    { name: 'tablet', width: 768, height: 1024 },
    { name: 'mobile', width: 390, height: 844 },
  ]) {
    await page.setViewportSize({ width: viewport.width, height: viewport.height });
    await page.waitForTimeout(300);
    results[viewport.name] = await page.evaluate(() => {
      const rect = selector => {
        const element = document.querySelector(selector);
        if (!element) return null;
        const box = element.getBoundingClientRect();
        return { x: box.x, y: box.y, width: box.width, height: box.height };
      };
      return {
        search: rect('#user-search'),
        role: rect('#user-role'),
        status: rect('#user-status-filter'),
        sort: rect('#user-sort'),
        reset: rect('.user-filter-reset .btn'),
        overflowX: document.documentElement.scrollWidth > document.documentElement.clientWidth,
      };
    });
  }

  await page.setViewportSize({ width: 1440, height: 900 });
  fs.mkdirSync('storage/framework/testing/screenshots', { recursive: true });
  await page.screenshot({ path: 'storage/framework/testing/screenshots/data-pengguna-desktop.png', fullPage: true });
  await page.setViewportSize({ width: 390, height: 844 });
  await page.screenshot({ path: 'storage/framework/testing/screenshots/data-pengguna-mobile.png', fullPage: true });

  await page.setViewportSize({ width: 1440, height: 900 });
  await page.fill('#user-search', 'naz');
  await page.waitForTimeout(700);
  const liveSearchRows = await page.locator('#user-table tbody tr').allInnerTexts();

  await page.selectOption('#user-role', 'siswa');
  await page.waitForTimeout(700);
  await page.selectOption('#user-status-filter', 'aktif');
  await page.waitForTimeout(700);
  await page.selectOption('#user-sort', 'name_asc');
  await page.waitForTimeout(700);

  const combinedSummary = await page.locator('[data-user-summary]').innerText();
  await page.fill('#user-search', 'zzzz-no-result');
  await page.waitForTimeout(700);
  const emptyState = await page.locator('#user-table').innerText();
  await page.getByRole('button', { name: 'Reset' }).click();
  await page.waitForTimeout(700);

  const resetState = await page.evaluate(() => ({
    q: document.querySelector('#user-search')?.value,
    role: document.querySelector('#user-role')?.value,
    status: document.querySelector('#user-status-filter')?.value,
    sort: document.querySelector('#user-sort')?.value,
  }));

  console.log(JSON.stringify({
    results,
    liveSearchRows,
    combinedSummary,
    emptyState: emptyState.includes('Tidak ada pengguna yang cocok'),
    resetState,
    consoleErrors,
    failedRequests,
  }, null, 2));

  await browser.close();
})().catch(error => {
  console.error(error);
  process.exit(1);
});
