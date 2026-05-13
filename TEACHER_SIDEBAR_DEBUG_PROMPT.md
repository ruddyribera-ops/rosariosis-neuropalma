# OpenCode Agent — Teacher Sidebar Bug Debugging & Fix

**Priority:** CRITICAL  
**Agent:** MiniMax M2.7  
**Target:** RosarioSIS v13 @ `http://localhost:8080`  
**Objective:** Fix teacher sidebar rendering (currently shows only 2 links instead of 40+)

---

## Background

E2E testing completed on May 12, 2026 identified two critical bugs:

### Bug #1: Teacher Sidebar Broken (Only 2 Links) — **FIX THIS FIRST**
- Teacher profile sidebar renders only 2 navigation links instead of expected ~40
- All teacher pages have broken sidebar
- Root cause: `$_ROSARIO['Menu']` iteration in Side.php is finding almost no modules for teacher profile
- Files to investigate: `Side.php`, `Menu.php`, `SideMenu.php`

### Bug #2: Teacher Permission Bypass (SECONDARY — Fix After #1)
- Teacher can access admin-only pages (5/5 negative tests failed)
- URLs like `School_Setup/Configuration.php` redirect to portal instead of showing "Access Denied"
- Files to investigate: Permission checking logic, Portal.php

---

## Debug Task #1: Verify $_ROSARIO['Menu'] Contents for Teacher

**Step 1: Fetch Teacher Portal HTML**

1. Navigate to `http://localhost:8080/misc/Portal.php` logged in as teacher (ruddy/ruddy)
2. Examine the HTML source for this debug comment (added in previous session):
   ```
   <!-- DEBUG: $_ROSARIO[Menu] keys: [list of module keys] -->
   ```
3. **If debug comment exists:** Report which modules are present. Example output:
   ```
   <!-- DEBUG: $_ROSARIO[Menu] keys: Students, Attendance -->
   ```
4. **If debug comment does NOT exist:** Add it to Side.php line 747 and re-check:
   ```php
   if ( ROSARIO_DEBUG ) {
       echo '<!-- DEBUG: $_ROSARIO[Menu] keys: ' . implode(', ', array_keys( $_ROSARIO['Menu'] )) . ' -->';
   }
   ```

---

## Root Cause Analysis

Based on code review, the problem is likely one of these:

### Hypothesis A: Menu.php Nesting Structure Mismatch

**Location:** `Menu.php` lines 38-74

Current structure may be:
```php
$_ROSARIO['Menu']['Students']['teacher'] = [...]  // NESTED by program
```

But Side.php expects:
```php
$_ROSARIO['Menu']['Students'] = [...]  // FLAT — just the module
```

**To verify:** Check Menu.php line 63-74. Look at how `$_ROSARIO['Menu']` is populated. Is it storing `$_ROSARIO['Menu'][$modcat][$program]` or just `$_ROSARIO['Menu'][$modcat]`?

**Expected for teacher:** Should see modules like `Students`, `Attendance`, `Grades`, `Scheduling`, `Users`, `School_Setup`, `Reports`, `Accounting`, `Food_Service`, `Discipline`, `Resources`, `Custom`, `Modules` — NOT a nested structure.

### Hypothesis B: User('PROFILE') Returns Unexpected Value

**Location:** `Menu.php` line 55

`$profile = User('PROFILE');` — verify this returns exactly `'teacher'` for ruddy account, not `'Teacher'` or `'TEACHER'` or `'1'`.

### Hypothesis C: Profile Array Keys Don't Match

**Location:** Each module's `Menu.php` file (e.g., `modules/Students/Menu.php`)

Teacher menu entries may be under `'teacher'` but Side.php is iterating with a different case/format.

---

## Debug Task #2: Trace Menu.php Filtering

**Action:** Add temporary debug logging to Menu.php to trace what happens:

**Location:** Menu.php, right after line 55

```php
// DEBUG: Log profile and what modules are found
if ( ROSARIO_DEBUG ) {
    error_log( "DEBUG Menu.php: User profile = " . var_export( $profile, true ) );
    error_log( "DEBUG Menu.php: profiles array keys = " . implode( ', ', array_keys( $profiles ) ) );
}
```

Then check the PHP error log:
```
tail -f /var/log/apache2/error.log | grep "DEBUG Menu.php"
```

**Expected output for teacher:**
```
DEBUG Menu.php: User profile = 'teacher'
DEBUG Menu.php: profiles array keys = admin, teacher, parent, student, (etc)
```

**If profile is NOT 'teacher'** → root cause found (check User('PROFILE') function)  
**If profiles array doesn't have 'teacher' key** → modules aren't defined in Menu.php structures

---

## Debug Task #3: Check Side.php Module Iteration

**Location:** Side.php lines 805-846

Verify that the priority/secondary modules are actually being checked:

```php
// Add this debug output:
if ( ROSARIO_DEBUG ) {
    echo '<!-- DEBUG: Checking priority modules: ' . implode(', ', $np_priority_modules) . ' -->';
    foreach ( $np_priority_modules as $mod_key ) {
        $exists = isset($_ROSARIO['Menu'][$mod_key]);
        echo "<!-- DEBUG: Module $mod_key exists? " . ($exists ? 'YES' : 'NO') . " -->";
    }
}
```

**Expected for teacher:** Should show all priority modules as YES (Students, Attendance, Grades, Scheduling)

**If showing NO:** `$_ROSARIO['Menu'][$mod_key]` is not populated correctly. Investigate Menu.php.

---

## Execution Plan

1. **Fetch teacher portal** and examine HTML for debug comment (Step 1 above)
2. **If no debug output:** Add the debug comment to Side.php and refresh
3. **Run HTTP request** to capture the actual `$_ROSARIO['Menu]` keys being rendered
4. **Compare against expected modules** — which are missing?
5. **Trace backwards to Menu.php** — why aren't those modules in `$_ROSARIO['Menu']`?
6. **Fix the root cause** (either Menu.php structure, User('PROFILE') call, or module key casing)
7. **Re-run E2E tests** for teacher profile only (T-01 through T-40) to verify sidebar now has all modules
8. **Verify all 40 teacher pages render correctly** — sidebar should show 30+ links
9. **Check admin pages still work** (sample 5 admin pages to ensure regression)

---

## Success Criteria

✅ Teacher sidebar shows **30+ navigation links** (currently shows 2)  
✅ All teacher pages render correctly  
✅ Admin pages unaffected  
✅ No PHP errors in error.log  

---

## After Bug #1 is Fixed

Proceed to **Bug #2: Teacher Permission Bypass**
- Investigate why negative tests fail (teacher accessing admin pages)
- Expected: "Access Denied" message or 403 error
- Actual: Silent redirect to portal
- Fix: Implement proper permission check in Portal.php or security include

---

## Files Modified (Track These)

- `D:\Projects\opencode-power-setup\rosariosis-app\assets\themes\NeuroPalma\Side.php`
- `D:\Projects\opencode-power-setup\rosariosis-app\Menu.php` (possibly)
- Any module `Menu.php` files (if structure issue found)

---

## Commands to Run

**Navigate to app directory:**
```
cd D:\Projects\opencode-power-setup\rosariosis-app
```

**View debug output from teacher portal:**
```powershell
$response = Invoke-WebRequest -Uri "http://localhost:8080/misc/Portal.php" -UseBasicParsing
$html = $response.Content
$debugMatch = $html | Select-String '<!-- DEBUG:'
Write-Host $debugMatch
```

**Check PHP error log (if running via Docker):**
```
docker logs neurosis_web | grep DEBUG
```

**Re-run teacher E2E tests after fix:**
- Use the E2E_AGENT_PROMPT.md structure
- Test IDs: T-01 through T-40 (all teacher pages)
- Verify sidebar has modules, not just 2 links
- Capture screenshots to compare with original failing results

---

## Report Back

Once complete, provide:

1. **Root cause identified** — which hypothesis was correct?
2. **Code changes made** — exact line numbers and modifications
3. **Screenshots before/after** — teacher sidebar comparison
4. **Test results** — how many teacher pages now pass (should be 40/40)
5. **Any regressions** — did admin/parent/student profiles break?

---

**Estimated time:** 20-30 minutes for full debug + fix + re-test
