const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'http://localhost:8080';
const RESULTS_DIR = path.join(__dirname, 'e2e_interactivity_results');
const SCREENSHOTS_DIR = path.join(RESULTS_DIR, 'screenshots');

const CREDENTIALS = {
  admin: { username: 'admin', password: 'admin' },
  teacher: { username: 'ruddy', password: 'ruddy' },
  parent: { username: 'parent', password: 'parent' },
  student: { username: 'student', password: 'student' }
};

// ===== GLOBAL RESULTS =====
const results = {
  admin: { nav: { pass: 0, fail: 0, items: [] }, forms: [], actions: [], errors: [] },
  teacher: { nav: { pass: 0, fail: 0, items: [] }, forms: [], actions: [], errors: [] },
  parent: { nav: { pass: 0, fail: 0, items: [] }, forms: [], actions: [], errors: [] },
  student: { nav: { pass: 0, fail: 0, items: [] }, forms: [], actions: [], errors: [] },
  global: { errors: [] }
};

const PROFILES = ['admin', 'teacher', 'parent', 'student'];

// ===== UTILITY FUNCTIONS =====

function ensureDir(dir) {
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }
}

function captureError(resultsObj, type, profile, url, msg) {
  if (!resultsObj[profile]) return;
  resultsObj[profile].errors.push({
    type: type,
    url: url,
    msg: msg,
    ts: new Date().toISOString()
  });
}

function logResult(msg) {
  console.log('[E2E] ' + msg);
}

async function checkPhpErrors(page, resultsObj, profile, context) {
  try {
    var errors = await page.evaluate(function() {
      var text = document.body ? document.body.innerText : '';
      var found = [];
      if (text.indexOf('Fatal error') !== -1) found.push('Fatal error');
      if (text.indexOf('PHP Fatal error') !== -1) found.push('PHP Fatal error');
      if (text.indexOf('Parse error') !== -1) found.push('Parse error');
      if (text.indexOf('Uncaught') !== -1) found.push('Uncaught error');
      if (text.indexOf('Stack trace') !== -1) found.push('Stack trace');
      if (text.indexOf('syntax error') !== -1) found.push('Syntax error');
      return found;
    });
    if (errors.length > 0) {
      captureError(resultsObj, 'php_error', profile, page.url(),
        errors.join(', ') + ' [' + context + ']');
      return errors;
    }
    return [];
  } catch (e) {
    return [];
  }
}

async function checkRedirectLoop(page, resultsObj, profile, expectedModule) {
  var currentUrl = page.url();
  // Portal redirect = CRITICAL bug (clicked a module but ended up on Portal)
  if (currentUrl.indexOf('Portal.php') !== -1 || currentUrl === BASE_URL + '/index.php' || currentUrl === BASE_URL + '/') {
    captureError(resultsObj, 'redirect_loop', profile, currentUrl,
      'PORTAL REDIRECT after clicking ' + expectedModule);
    return true;
  }
  // Login redirect = user got logged out
  if (currentUrl.indexOf('login.php') !== -1) {
    captureError(resultsObj, 'redirect_loop', profile, currentUrl,
      'LOGIN REDIRECT after clicking ' + expectedModule);
    return true;
  }
  return false;
}

// ===== LOGIN FUNCTION =====

async function login(page, profile) {
  var creds = CREDENTIALS[profile];
  logResult('Logging in as ' + profile + ' (' + creds.username + ')');

  await page.goto(BASE_URL, { waitUntil: 'networkidle' });
  await page.waitForTimeout(1000);

  if (page.url().indexOf('Modules.php') !== -1 ||
      page.url().indexOf('Portal') !== -1 ||
      page.url().indexOf('side.php') !== -1) {
    logResult('Already logged in as ' + profile + ' at ' + page.url());
    return;
  }

  try {
    await page.fill('input[name=USERNAME]', creds.username);
    await page.fill('input[name=PASSWORD]', creds.password);
  } catch (e1) {
    try {
      await page.fill('input[name=username]', creds.username);
      await page.fill('input[name=password]', creds.password);
    } catch (e2) {
      try {
        await page.fill('#USERNAME', creds.username);
        await page.fill('#PASSWORD', creds.password);
      } catch (e3) {
        logResult('Could not fill login form for ' + profile);
        throw e3;
      }
    }
  }

  try {
    await page.click('input[type=submit]');
  } catch (e) {
    await page.click('button[type=submit]');
  }

  await page.waitForLoadState('networkidle');
  await page.waitForTimeout(2000);

  logResult('Login done for ' + profile + ' - URL: ' + page.url());
}

// ===== HTTP MONITORING =====

async function setupHttpMonitoring(page, resultsObj) {
  page.on('response', function(response) {
    var status = response.status();
    if (status >= 400) {
      if (status !== 401) {
        captureError(resultsObj, 'http_error', 'global', response.url(),
          'HTTP ' + status);
      }
    }
  });

  page.on('console', function(msg) {
    if (msg.type() === 'error') {
      captureError(resultsObj, 'console_error', 'global', page.url(),
        msg.text());
    }
  });
}

// ===== NAVIGATION HELPERS =====

async function clickModule(page, moduleName, resultsObj, profile) {
  var selector = 'a.np-nav-item[data-mod="' + moduleName + '"]';
  var el = await page.$(selector);
  if (!el) {
    logResult('Module not found: ' + moduleName + ' for ' + profile);
    resultsObj[profile].nav.fail++;
    resultsObj[profile].nav.items.push({
      module: moduleName,
      status: 'fail',
      reason: 'selector not found'
    });
    return { status: 'fail', reason: 'not found' };
  }

  var beforeUrl = page.url();
  try {
    await el.scrollIntoViewIfNeeded();
    await page.waitForTimeout(500);
    await page.click(selector, { force: true });
    await page.waitForLoadState('networkidle', { timeout: 15000 }).catch(
      function() {
        logResult('networkidle timeout for ' + moduleName + ', continuing');
      }
    );
    await page.waitForTimeout(2000);

    await checkPhpErrors(page, resultsObj, profile, 'nav:' + moduleName);
    var isRedirect = await checkRedirectLoop(page, resultsObj, profile, moduleName);

    var screenshotFile = profile + '_' + moduleName + '.png';
    await page.screenshot({
      path: path.join(SCREENSHOTS_DIR, screenshotFile),
      fullPage: true
    });

    if (isRedirect) {
      resultsObj[profile].nav.fail++;
      resultsObj[profile].nav.items.push({
        module: moduleName,
        status: 'fail',
        reason: 'redirect_to_portal',
        beforeUrl: beforeUrl,
        afterUrl: page.url()
      });
      logResult('Module REDIRECT: ' + moduleName + ' for ' + profile +
        ' -> ' + page.url());
      return { status: 'fail', reason: 'redirect_to_portal', afterUrl: page.url() };
    }

    resultsObj[profile].nav.pass++;
    resultsObj[profile].nav.items.push({
      module: moduleName,
      status: 'pass',
      beforeUrl: beforeUrl,
      afterUrl: page.url()
    });

    logResult('Module OK: ' + moduleName + ' for ' + profile +
      ' -> ' + page.url());
    return { status: 'pass', afterUrl: page.url() };
  } catch (e) {
    resultsObj[profile].nav.fail++;
    resultsObj[profile].nav.items.push({
      module: moduleName,
      status: 'fail',
      beforeUrl: beforeUrl,
      error: e.message
    });
    captureError(resultsObj, 'nav_error', profile, beforeUrl,
      moduleName + ': ' + e.message);
    logResult('Module FAIL: ' + moduleName + ' for ' + profile +
      ' - ' + e.message);
    return { status: 'fail', reason: e.message };
  }
}

async function clickSubmenu(page, selector, resultsObj, profile, parentModule) {
  var el = await page.$(selector);
  if (!el) {
    logResult('Submenu not found: ' + selector + ' for ' + profile);
    resultsObj[profile].nav.fail++;
    resultsObj[profile].nav.items.push({
      module: 'sub:' + parentModule,
      status: 'fail',
      reason: 'selector not found'
    });
    return { status: 'fail', reason: 'not found' };
  }

  var beforeUrl = page.url();
  try {
    await el.scrollIntoViewIfNeeded();
    await page.waitForTimeout(500);
    await page.click(selector, { force: true });
    await page.waitForLoadState('networkidle', { timeout: 15000 }).catch(
      function() {
        logResult('networkidle timeout for submenu ' +
          parentModule + ', continuing');
      }
    );
    await page.waitForTimeout(2000);

    await checkPhpErrors(page, resultsObj, profile,
      'subnav:' + parentModule);
    await checkRedirectLoop(page, resultsObj, profile,
      'sub:' + parentModule);

    var screenshotFile = profile + '_sub_' + parentModule + '.png';
    await page.screenshot({
      path: path.join(SCREENSHOTS_DIR, screenshotFile),
      fullPage: true
    });

    resultsObj[profile].nav.pass++;
    resultsObj[profile].nav.items.push({
      module: 'sub:' + parentModule,
      status: 'pass',
      beforeUrl: beforeUrl,
      afterUrl: page.url()
    });

    logResult('Submenu OK: ' + parentModule + ' for ' + profile +
      ' -> ' + page.url());
    return { status: 'pass', afterUrl: page.url() };
  } catch (e) {
    resultsObj[profile].nav.fail++;
    resultsObj[profile].nav.items.push({
      module: 'sub:' + parentModule,
      status: 'fail',
      beforeUrl: beforeUrl,
      error: e.message
    });
    captureError(resultsObj, 'nav_error', profile, beforeUrl,
      'sub:' + parentModule + ': ' + e.message);
    logResult('Submenu FAIL: ' + parentModule + ' for ' + profile +
      ' - ' + e.message);
    return { status: 'fail', reason: e.message };
  }
}

// ===== PROFILE NAVIGATION TESTS =====

async function testAdminNavigation(page, resultsObj) {
  await login(page, 'admin');

  var modules = ['Students', 'Attendance', 'Grades', 'Scheduling',
    'Users', 'School_Setup', 'Accounting'];

  for (var i = 0; i < modules.length; i++) {
    await clickModule(page, modules[i], resultsObj, 'admin');
  }
}

async function testTeacherNavigation(page, resultsObj) {
  await login(page, 'teacher');

  var modules = ['Students', 'Attendance', 'Grades', 'Scheduling',
    'Reports', 'School_Setup'];

  for (var i = 0; i < modules.length; i++) {
    await clickModule(page, modules[i], resultsObj, 'teacher');
  }

  var submenus = [
    { parent: 'Grades', selector: 'a.np-nav-sub:has-text("Assignments")' },
    { parent: 'Grades', selector: 'a.np-nav-sub:has-text("Report Cards")' },
    { parent: 'Students', selector: 'a.np-nav-sub:has-text("Student Info")' }
  ];

  for (var j = 0; j < submenus.length; j++) {
    await clickSubmenu(page, submenus[j].selector, resultsObj,
      'teacher', submenus[j].parent);
  }
}

async function testParentNavigation(page, resultsObj) {
  await login(page, 'parent');

  var modules = ['Students', 'Attendance', 'Grades', 'Scheduling',
    'Reports'];

  for (var i = 0; i < modules.length; i++) {
    await clickModule(page, modules[i], resultsObj, 'parent');
  }
}

async function testStudentNavigation(page, resultsObj) {
  await login(page, 'student');

  var modules = ['Students', 'Attendance', 'Grades'];

  for (var i = 0; i < modules.length; i++) {
    await clickModule(page, modules[i], resultsObj, 'student');
  }
}

// ===== FORM ANALYSIS TESTS =====

async function testTeacherForms(page, resultsObj) {
  await login(page, 'teacher');

  await clickModule(page, 'Students', resultsObj, 'teacher');
  await page.waitForTimeout(1000);
  var studentCounts = await page.evaluate(function() {
    return {
      inputs: document.querySelectorAll('input').length,
      selects: document.querySelectorAll('select').length,
      textareas: document.querySelectorAll('textarea').length,
      buttons: document.querySelectorAll('button, input[type=submit]').length
    };
  }).catch(function() { return {}; });
  resultsObj.teacher.forms.push({ page: 'Students', counts: studentCounts });
  logResult('Form counts on Students: ' + JSON.stringify(studentCounts));

  await clickModule(page, 'Attendance', resultsObj, 'teacher');
  await page.waitForTimeout(1000);
  var attendanceCounts = await page.evaluate(function() {
    return {
      dateInputs: document.querySelectorAll(
        'input[type=date], input[name*=date], input[id*=date]'
      ).length,
      totalInputs: document.querySelectorAll('input').length,
      selects: document.querySelectorAll('select').length
    };
  }).catch(function() { return {}; });
  resultsObj.teacher.forms.push({ page: 'Attendance',
    dateFields: attendanceCounts });
  logResult('Date fields on Attendance: ' + JSON.stringify(attendanceCounts));

  await clickModule(page, 'Grades', resultsObj, 'teacher');
  await page.waitForTimeout(1000);
  var gradeCounts = await page.evaluate(function() {
    return {
      inputs: document.querySelectorAll('input').length,
      selects: document.querySelectorAll('select').length,
      buttons: document.querySelectorAll('button, input[type=submit]').length,
      links: document.querySelectorAll('a').length,
      forms: document.querySelectorAll('form').length
    };
  }).catch(function() { return {}; });
  resultsObj.teacher.forms.push({ page: 'Grades',
    interactiveElements: gradeCounts });
  logResult('Interactive elements on Grades: ' +
    JSON.stringify(gradeCounts));
}

async function testAdminForms(page, resultsObj) {
  await login(page, 'admin');

  await clickModule(page, 'Users', resultsObj, 'admin');
  await page.waitForTimeout(1000);
  var userCounts = await page.evaluate(function() {
    return {
      inputs: document.querySelectorAll('input').length,
      selects: document.querySelectorAll('select').length,
      buttons: document.querySelectorAll('button, input[type=submit]').length,
      forms: document.querySelectorAll('form').length
    };
  }).catch(function() { return {}; });
  resultsObj.admin.forms.push({ page: 'Users', counts: userCounts });
  logResult('Form counts on Users: ' + JSON.stringify(userCounts));

  await clickModule(page, 'School_Setup', resultsObj, 'admin');
  await page.waitForTimeout(1000);
  var schoolCounts = await page.evaluate(function() {
    return {
      forms: document.querySelectorAll('form').length,
      inputElements: document.querySelectorAll('input, select, textarea').length
    };
  }).catch(function() { return {}; });
  resultsObj.admin.forms.push({ page: 'School_Setup',
    counts: schoolCounts });
  logResult('Form counts on School_Setup: ' + JSON.stringify(schoolCounts));

  await clickModule(page, 'Scheduling', resultsObj, 'admin');
  await page.waitForTimeout(1000);
  var schedulingCounts = await page.evaluate(function() {
    return {
      forms: document.querySelectorAll('form').length,
      links: document.querySelectorAll('a').length,
      buttons: document.querySelectorAll('button, input[type=submit]').length
    };
  }).catch(function() { return {}; });
  resultsObj.admin.forms.push({ page: 'Scheduling',
    counts: schedulingCounts });
  logResult('Interactive elements on Scheduling: ' +
    JSON.stringify(schedulingCounts));
}

// ===== PAGE ACTION TESTS =====

async function testPageActions(page, resultsObj) {
  await login(page, 'teacher');

  await clickModule(page, 'Students', resultsObj, 'teacher');
  await page.waitForTimeout(1000);

  var firstLink = await page.$('a');
  if (firstLink) {
    try {
      await firstLink.click();
      await page.waitForLoadState('networkidle',
        { timeout: 10000 }).catch(function() {});
      await page.waitForTimeout(2000);
      resultsObj.teacher.actions.push({
        type: 'click_first_link', status: 'pass', url: page.url()
      });
      logResult('Action OK: clicked first link on Students');
    } catch (e) {
      resultsObj.teacher.actions.push({
        type: 'click_first_link', status: 'fail', error: e.message
      });
      captureError(resultsObj, 'action_error', 'teacher', page.url(),
        'click_first_link: ' + e.message);
      logResult('Action FAIL: click_first_link - ' + e.message);
    }
  }

  await clickModule(page, 'Attendance', resultsObj, 'teacher');
  await page.waitForTimeout(1000);

  var firstButton = await page.$('button, input[type=submit]');
  if (firstButton) {
    try {
      await firstButton.click();
      await page.waitForLoadState('networkidle',
        { timeout: 10000 }).catch(function() {});
      await page.waitForTimeout(2000);
      resultsObj.teacher.actions.push({
        type: 'click_first_button', status: 'pass', url: page.url()
      });
      logResult('Action OK: clicked first button on Attendance');
    } catch (e) {
      resultsObj.teacher.actions.push({
        type: 'click_first_button', status: 'fail', error: e.message
      });
      captureError(resultsObj, 'action_error', 'teacher', page.url(),
        'click_first_button: ' + e.message);
      logResult('Action FAIL: click_first_button - ' + e.message);
    }
  }
}

// ===== RUNNER FUNCTION =====

async function runSingle(context, testFn, profileLabel) {
  var page = await context.newPage();
  await setupHttpMonitoring(page, results);

  try {
    await testFn(page, results);
    logResult('Test completed for ' + profileLabel);
  } catch (e) {
    captureError(results, 'test_error', profileLabel, page.url(),
      e.message);
    logResult('Test error for ' + profileLabel + ': ' + e.message);
  } finally {
    await page.close();
  }
}

// ===== REPORT GENERATION =====

function generateReport(resultsObj) {
  ensureDir(RESULTS_DIR);
  var reportPath = path.join(RESULTS_DIR, 'INTERACTIVITY_RESULTS.md');

  var md = '';
  md += '# RosarioSIS E2E Interactivity Test Results\n';
  md += '\n';
  md += '**Generated:** ' + new Date().toISOString() + '\n';
  md += '**Base URL:** ' + BASE_URL + '\n';
  md += '\n';

  md += '## Summary\n';
  md += '\n';
  md += '| Profile | Nav Pass | Nav Fail | Forms | Actions | Errors |\n';
  md += '|---------|----------|----------|-------|---------|--------|\n';

  var totalPass = 0;
  var totalFail = 0;
  var totalErrors = 0;

  for (var i = 0; i < PROFILES.length; i++) {
    var p = PROFILES[i];
    var r = resultsObj[p];
    totalPass += r.nav.pass;
    totalFail += r.nav.fail;
    totalErrors += r.errors.length;
    md += '| ' + p + ' | ' + r.nav.pass + ' | ' + r.nav.fail +
      ' | ' + r.forms.length + ' | ' + r.actions.length +
      ' | ' + r.errors.length + ' |\n';
  }

  md += '| **TOTAL** | **' + totalPass + '** | **' + totalFail +
    '** | | | **' + totalErrors + '** |\n';
  md += '\n';

  // Detailed per profile
  for (var i = 0; i < PROFILES.length; i++) {
    var p = PROFILES[i];
    var r = resultsObj[p];
    var pName = p.charAt(0).toUpperCase() + p.slice(1);

    md += '## ' + pName + '\n';
    md += '\n';

    md += '### Navigation\n';
    md += '\n';
    if (r.nav.items.length > 0) {
      md += '| Module | Status | URL |\n';
      md += '|--------|--------|-----|\n';
      for (var j = 0; j < r.nav.items.length; j++) {
        var item = r.nav.items[j];
        var url = item.afterUrl || item.error || item.reason || '';
        md += '| ' + item.module + ' | ' + item.status +
          ' | ' + url + ' |\n';
      }
    } else {
      md += '_No navigation items tested._\n';
    }
    md += '\n';

    if (r.forms.length > 0) {
      md += '### Form Analysis\n';
      md += '\n';
      for (var j = 0; j < r.forms.length; j++) {
        var f = r.forms[j];
        md += '- **' + f.page + '**: ';
        var data = f.counts || f.dateFields || f.interactiveElements || {};
        md += JSON.stringify(data) + '\n';
      }
      md += '\n';
    }

    if (r.actions.length > 0) {
      md += '### Page Actions\n';
      md += '\n';
      md += '| Action | Status | Detail |\n';
      md += '|--------|--------|--------|\n';
      for (var j = 0; j < r.actions.length; j++) {
        var a = r.actions[j];
        md += '| ' + a.type + ' | ' + a.status +
          ' | ' + (a.url || a.error || '') + ' |\n';
      }
      md += '\n';
    }

    if (r.errors.length > 0) {
      md += '### Errors\n';
      md += '\n';
      md += '| Type | URL | Message |\n';
      md += '|------|-----|--------|\n';
      for (var j = 0; j < r.errors.length; j++) {
        var err = r.errors[j];
        md += '| ' + err.type + ' | ' + err.url +
          ' | ' + err.msg + ' |\n';
      }
      md += '\n';
    }
  }

  md += '## Screenshots\n';
  md += '\n';
  md += 'Screenshots saved to: `' + SCREENSHOTS_DIR + '`\n';
  md += '\n';

  md += '## Legend\n';
  md += '\n';
  md += '- **Nav Pass/Fail**: Module navigation click success/failure\n';
  md += '- **Forms**: Form element counts on various pages\n';
  md += '- **Actions**: Page action tests (clicking links, buttons)\n';
  md += '- **Errors**: PHP errors, redirect loops, HTTP errors, ' +
    'navigation errors\n';
  md += '\n';

  fs.writeFileSync(reportPath, md, 'utf8');
  logResult('Report written to ' + reportPath);

  return {
    totalPass: totalPass,
    totalFail: totalFail,
    totalErrors: totalErrors,
    reportPath: reportPath
  };
}

// ===== MAIN =====

async function main() {
  logResult('Starting E2E Interactivity Tests');
  logResult('Base URL: ' + BASE_URL);

  ensureDir(RESULTS_DIR);
  ensureDir(SCREENSHOTS_DIR);

  var browser = await chromium.launch({ headless: true });

  var adminCtx = await browser.newContext();
  var teacherCtx = await browser.newContext();
  var parentCtx = await browser.newContext();
  var studentCtx = await browser.newContext();
  var formsCtx = await browser.newContext();
  var actionsCtx = await browser.newContext();

  try {
    logResult('--- Admin Navigation ---');
    await runSingle(adminCtx, testAdminNavigation, 'admin');

    logResult('--- Teacher Navigation ---');
    await runSingle(teacherCtx, testTeacherNavigation, 'teacher');

    logResult('--- Parent Navigation ---');
    await runSingle(parentCtx, testParentNavigation, 'parent');

    logResult('--- Student Navigation ---');
    await runSingle(studentCtx, testStudentNavigation, 'student');

    logResult('--- Teacher Forms ---');
    await runSingle(formsCtx, testTeacherForms, 'teacher');

    logResult('--- Admin Forms ---');
    await runSingle(formsCtx, testAdminForms, 'admin');

    logResult('--- Page Actions ---');
    await runSingle(actionsCtx, testPageActions, 'teacher');

  } finally {
    await browser.close();
  }

  var summary = generateReport(results);

  logResult('========================================');
  logResult('E2E Interactivity Tests Complete');
  logResult('Passed: ' + summary.totalPass);
  logResult('Failed: ' + summary.totalFail);
  logResult('Errors: ' + summary.totalErrors);
  logResult('Report: ' + summary.reportPath);
  logResult('========================================');

  console.log('\n=== INTERACTIVITY TEST SUMMARY ===');
  console.log('Passed navigation clicks: ' + summary.totalPass);
  console.log('Failed navigation clicks: ' + summary.totalFail);
  console.log('Total errors captured: ' + summary.totalErrors);
  for (var i = 0; i < PROFILES.length; i++) {
    var p = PROFILES[i];
    var r = results[p];
    console.log('  ' + p + ': ' + r.nav.pass + ' pass, ' +
      r.nav.fail + ' fail, ' + r.errors.length + ' errors, ' +
      r.forms.length + ' forms, ' + r.actions.length + ' actions');
  }
  console.log('Report: ' + summary.reportPath);
  console.log('========================================');
}

main().catch(function(err) {
  console.error('Fatal error in main():', err);
  process.exit(1);
});
