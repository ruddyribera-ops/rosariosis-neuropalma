const { chromium } = require("playwright");
const BASE_URL = "http://localhost:8080";
(async () => {
  const browser = await chromium.launch({ headless: true });
  const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
  const page = await ctx.newPage();
  await page.goto(BASE_URL);
  await page.fill("input[name=USERNAME]", "ruddy");
  await page.fill("input[name=PASSWORD]", "ruddy");
  await page.click("input[type=submit]");
  await page.waitForLoadState("networkidle");
  await page.waitForTimeout(2000);

  var modules = ["Eligibility", "Discipline", "Accounting", "Food_Service", "Resources"];
  var pass = 0;
  for (const mod of modules) {
    var sel = 'a.np-nav-item[data-mod="' + mod + '"]';
    var el = await page.$(sel);
    if (!el) { console.log("NOT FOUND: " + mod); continue; }
    await el.scrollIntoViewIfNeeded();
    await page.waitForTimeout(300);
    await page.click(sel, { force: true });
    await page.waitForLoadState("networkidle", { timeout: 10000 }).catch(function(){});
    await page.waitForTimeout(1500);
    var url = page.url();
    if (url.indexOf("Portal.php") === -1) {
      console.log("  OK [" + mod + "] -> " + url);
      pass++;
    } else {
      console.log("  REDIRECT [" + mod + "] -> " + url);
    }
  }
  console.log("Result: " + pass + "/5 pass");
  await browser.close();
})();
