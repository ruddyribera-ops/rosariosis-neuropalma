const { chromium } = require("playwright");
const BASE_URL = "http://localhost:8080";

(async () => {
  const browser = await chromium.launch({ headless: true });
  const ctx = await browser.newContext();
  const page = await ctx.newPage();

  // Login as teacher
  await page.goto(BASE_URL);
  await page.fill("input[name=USERNAME]", "ruddy");
  await page.fill("input[name=PASSWORD]", "ruddy");
  await page.click("input[type=submit]");
  await page.waitForLoadState("networkidle");
  await page.waitForTimeout(2000);

  // Count sidebar links
  const links = await page.$$eval("a.np-nav-item", function(els) {
    return els.map(function(a) {
      return {
        text: a.textContent.trim(),
        href: a.href,
        mod: a.getAttribute("data-mod")
      };
    });
  });

  console.log("Sidebar modules (" + links.length + "):");
  links.forEach(function(l) {
    console.log("  [" + l.mod + "] " + l.text);
  });

  // Click each module
  var pass = 0, fail = 0;
  for (const link of links) {
    if (!link.mod) continue;
    var beforeHref = page.url();
    try {
      var selector = 'a.np-nav-item[data-mod="' + link.mod + '"]';
      await page.click(selector, { force: true });
      await page.waitForLoadState("networkidle", { timeout: 10000 }).catch(function() {});
      await page.waitForTimeout(2000);
      var afterUrl = page.url();

      if (afterUrl.indexOf("Portal.php") !== -1 && beforeHref.indexOf("Portal.php") === -1) {
        console.log("  FAIL [" + link.mod + "] -> PORTAL REDIRECT");
        fail++;
      } else {
        console.log("  OK   [" + link.mod + "] -> " + afterUrl);
        pass++;
      }
    } catch(e) {
      console.log("  FAIL [" + link.mod + "] error: " + e.message.substring(0, 60));
      fail++;
    }
  }

  console.log("\nResult: " + pass + " pass / " + fail + " fail");
  await browser.close();
})();
