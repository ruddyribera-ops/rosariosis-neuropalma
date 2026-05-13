# OpenCode Agent — E2E Interactivity Testing (Full App)

**Priority:** CRITICAL  
**Agent:** MiniMax M2.7 (Playwright automation)  
**Target:** RosarioSIS v13 @ `http://localhost:8080`  
**Objective:** Test full application interactivity — sidebar clicks, page navigation, form submissions, interactions per profile

**Date:** May 12, 2026  
**Theme:** NeuroPalma (Side.php + stylesheet.css + Portal.php)

---

## Overview

**ISSUE IDENTIFIED:** Teacher (ruddy) profile — clicking sidebar modules redirects straight back to main page instead of loading the module page.

**Goal:** Full interactivity E2E test to verify:
1. ✅ Sidebar module links work (click → page loads, NOT redirect back)
2. ✅ Forms submit correctly
3. ✅ Filters/searches work
4. ✅ Navigation breadcrumbs work
5. ✅ Buttons/actions execute
6. ✅ No JavaScript errors
7. ✅ No PHP errors/fatal exceptions

---

## Test Structure

### Phase 1: Login & Sidebar Navigation
### Phase 2: Form Interactions
### Phase 3: Page-Specific Actions
### Phase 4: Cross-Profile Consistency

---

## Phase 1: Login & Sidebar Navigation

### 1.1 Admin Profile Login & Module Clicks

**Login:** admin / admin  
**Duration:** 5+ minutes navigating

| Step | Action | Expected | Verify |
|------|--------|----------|--------|
| 1 | Login admin/admin | Portal loads | Page title = "Portal" |
| 2 | Click "Students" module | Students page loads | URL contains `Students/` |
| 3 | Check sidebar still visible | Sidebar rendered | "Students" module highlighted |
| 4 | Click "Student Info" submenu | Student.php loads | URL = `/Students/Student.php` |
| 5 | Click "Attendance" module | Attendance page loads | Sidebar shows Attendance highlighted |
| 6 | Click "Daily Attendance" | DailyAttendance.php loads | Page content visible |
| 7 | Click portal logo/home | Back to Portal | Dashboard renders |
| 8 | Click "Grades" module | Grades page loads | Sidebar shows Grades highlighted |
| 9 | Click "Grade Scales" | GradeScales.php loads | Content loads (not redirect) |
| 10 | Click "Scheduling" module | Scheduling loads | URL contains `Scheduling/` |

**Capture:** Screenshots for steps 2, 5, 7, 8, 10  
**Check:** Browser console for JS errors after each click

---

### 1.2 Teacher Profile Login & Module Clicks

**Login:** ruddy / ruddy  
**Duration:** 10+ minutes (most detailed — this is where the bug is)

| Step | Action | Expected | Verify |
|------|--------|----------|--------|
| 1 | Login ruddy/ruddy | Portal loads | Page title = "Portal" |
| 2 | Verify sidebar has 55+ links | Sidebar complete | Count links in sidebar (should be ~55, not 2) |
| 3 | Click "Students" module | Students/Student.php loads | URL = `Students/Student.php`, NOT redirected to Portal |
| 4 | Verify page content | Student list/info renders | Page has actual content (table, form, etc.) |
| 5 | Click "Attendance" module | Attendance page loads | URL contains `Attendance/`, NOT Portal redirect |
| 6 | Click "Daily Attendance" submenu | DailyAttendance.php loads | Page renders normally |
| 7 | Click portal home icon | Back to Portal | Dashboard renders |
| 8 | Click "Grades" module | Grades page loads | URL = `Grades/`, NOT redirect |
| 9 | Click "Grade Scales" submenu | GradeScales.php loads | Content visible |
| 10 | Click "Scheduling" module | Scheduling page loads | URL contains `Scheduling/` |
| 11 | Try "Courses" submenu | Courses.php loads | Page renders |
| 12 | Try "Scheduling Groups" | SchedulingGroups.php loads | Content renders |
| 13 | Navigate to "Reports" | Reports page loads | URL = `Reports/` |
| 14 | Try any report | Report page loads | No redirect back to Portal |
| 15 | Click "School Setup" module | School_Setup page loads | URL contains `School_Setup/` |
| 16 | Try "Calendar" submenu | Calendar.php loads | Calendar content renders |

**CRITICAL:** Each click should load a NEW page with different content, NOT redirect back to Portal.

**Capture:** Screenshots for steps 1, 3, 5, 8, 10, 13, 15  
**Critical logs:** If ANY step shows redirect to Portal → screenshot + URL log

---

### 1.3 Parent Profile Login & Module Clicks

**Login:** parent / parent  
**Duration:** 5+ minutes

| Step | Action | Expected | Verify |
|------|--------|----------|--------|
| 1 | Login parent/parent | Portal loads | Parent dashboard |
| 2 | Click "Student Info" module | Student.php loads | Page renders |
| 3 | Click "Grades" module | Grades page loads | URL correct |
| 4 | Click "Attendance" module | Attendance page loads | URL correct |
| 5 | Try "Food Service" | Food_Service/Accounts.php loads | Page renders |
| 6 | Try "Registration" | Custom/Registration.php loads | Form visible |

**Verify:** No unexpected redirects back to Portal

---

### 1.4 Student Profile Login & Module Clicks

**Login:** student / student  
**Duration:** 3+ minutes

| Step | Action | Expected | Verify |
|------|--------|----------|--------|
| 1 | Login student/student | Portal loads | Student dashboard |
| 2 | Click "Student Info" | Student.php loads | Page renders |
| 3 | Click "Grades" | StudentGrades.php loads | Page renders |
| 4 | Click "Attendance" | DailySummary.php loads | Page renders |
| 5 | Click "Calendar" | Calendar.php loads | Calendar renders |

**Verify:** All pages load correctly, no redirects

---

## Phase 2: Form Interactions

### 2.1 Teacher Profile — Form Submissions

**Login:** ruddy / ruddy

| Step | Module | Page | Action | Expected | Result |
|------|--------|------|--------|----------|--------|
| 1 | Students | Student.php | Click on student record | Student detail page loads | Page renders (not Portal redirect) |
| 2 | Attendance | DailyAttendance.php | Select date/period | Attendance data displays | Data loads (not error) |
| 3 | Grades | StudentGrades.php | Try to view grades | Grade table loads | Content visible (not redirect) |
| 4 | Scheduling | Courses.php | Browse courses | Course list displays | No redirect |
| 5 | School_Setup | Calendar.php | View calendar | Calendar renders | Dates visible |
| 6 | Reports | (any report) | Try to generate | Report page loads | No redirect to Portal |

**Capture:** Screenshot of each form/page loaded successfully

---

### 2.2 Admin Profile — Form Submissions (Sample 5)

| Step | Module | Page | Action | Expected | Result |
|------|--------|------|--------|----------|--------|
| 1 | Users | Profiles.php | View/edit profile | Profile form loads | Admin can edit |
| 2 | School_Setup | Configuration.php | View config | Config page loads | Admin settings visible |
| 3 | Students | StudentFields.php | View student fields | Fields table loads | Admin can manage |
| 4 | Accounting | Incomes.php | View income config | Income page loads | Admin can manage |
| 5 | Scheduling | Courses.php | Manage courses | Course form loads | Admin can add/edit |

**Verify:** Admin forms submit without errors

---

## Phase 3: Page-Specific Actions

### 3.1 Teacher Profile — Interactive Elements

#### Page: Students/Student.php
- [ ] Click student name → Student detail page loads (not Portal redirect)
- [ ] Click "Associated Parents" button → Parent list loads
- [ ] Click filter/search field → Filter works
- [ ] Click "Advanced Report" button → Report page loads

#### Page: Attendance/DailyAttendance.php
- [ ] Select date from calendar → Data refreshes
- [ ] Click period selector → Period changes
- [ ] Try to mark attendance (if allowed) → Action processes
- [ ] Click "Print" button → Print dialog appears (or PDF opens)

#### Page: Grades/StudentGrades.php
- [ ] Click student name → Student grades detail loads
- [ ] Filter by period → Data updates
- [ ] Click "Export" button → File downloads (if available)

#### Page: Scheduling/Courses.php
- [ ] Click course name → Course detail loads
- [ ] Click "Schedule" button → Schedule page loads
- [ ] Try to edit (if allowed) → Edit form loads

#### Page: School_Setup/Calendar.php
- [ ] Click date → Date detail loads (if available)
- [ ] Try to add event (if allowed) → Event form loads
- [ ] Click "Print Calendar" → Print dialog

### 3.2 Admin Profile — Sample Actions (5 pages)

#### Page: Users/Profiles.php
- [ ] Click "Edit" → Edit form loads
- [ ] Click "Delete" → Confirmation dialog appears
- [ ] Click "Add New" → New profile form loads

#### Page: School_Setup/Configuration.php
- [ ] Click any config field → Form loads
- [ ] Change value → Change detects
- [ ] Click "Save" → Change saves (or error message if invalid)

#### Page: Students/StudentFields.php
- [ ] Click "Add Field" → New field form loads
- [ ] Click "Edit" on existing field → Edit form loads
- [ ] Try to delete → Confirmation dialog

#### Page: Accounting/Incomes.php
- [ ] View income types → Table loads
- [ ] Click "Add Income Type" → Form loads
- [ ] Try to edit income → Form loads

#### Page: Scheduling/Courses.php
- [ ] View course list → Courses display
- [ ] Click "Add Course" → New course form loads
- [ ] Click "Edit" → Course edit form loads

---

## Phase 4: Cross-Profile Consistency

### 4.1 Verify No Broken Links Across Profiles

For each profile (admin, teacher, parent, student):
1. Load Portal
2. For each sidebar module:
   - Click module → page loads
   - Click 1 submenu → subpage loads
   - Verify no redirect back to Portal
3. Count successful page loads vs failed

**Target:** 100% success rate (0 redirects back to Portal)

---

## Phase 5: JavaScript & PHP Error Monitoring

### 5.1 Console Errors

After EACH page load, check browser console for:
- ❌ JavaScript errors (`console.error`)
- ❌ PHP warnings/fatal errors
- ❌ Network 404/500 errors
- ⚠️ Deprecation warnings (log but don't fail)

**Capture:** Screenshot of console if any error found

### 5.2 Network Errors

Monitor all HTTP requests for:
- ❌ 404 (Not Found)
- ❌ 500 (Server Error)
- ❌ 403 (Forbidden — unexpected)
- ⚠️ 302/301 (Redirects — log but verify they're expected)

**Critical:** If ANY redirect loops detected (Portal → Page → Portal), screenshot and flag

---

## Execution Instructions

### Setup
```powershell
cd D:\Projects\opencode-power-setup\rosariosis-app
# Ensure RosarioSIS is running on localhost:8080
# Run Playwright browser automation
```

### Login Credentials
```
Admin:   admin / admin
Teacher: ruddy / ruddy
Parent:  parent / parent
Student: student / student
```

### Screenshot Naming
```
INTERACTIVITY_{PROFILE}_{PAGE}_{STEP}.png
Example: INTERACTIVITY_teacher_Students_click.png
```

### Error Log Format
```
If redirect detected:
ERROR_REDIRECT_{PROFILE}_{SOURCE}_{TARGET}
Example: ERROR_REDIRECT_teacher_Students_Portal.png
```

---

## Success Criteria

✅ **Phase 1 (Navigation):**
- Admin: All module clicks load pages (0 redirects)
- Teacher: All module clicks load pages (NOT redirect to Portal) ← **CRITICAL**
- Parent: All module clicks load pages (0 redirects)
- Student: All module clicks load pages (0 redirects)

✅ **Phase 2 (Forms):**
- Teacher can interact with forms on each page
- Admin forms submit without errors
- No form submission loops

✅ **Phase 3 (Page Actions):**
- Buttons work (Print, Export, Edit, Delete, Add)
- Filters/searches work
- Detail pages load correctly

✅ **Phase 4 (Consistency):**
- All 4 profiles navigate consistently
- No unexpected redirects across any profile

✅ **Phase 5 (Errors):**
- 0 JavaScript errors in console
- 0 PHP fatal errors
- 0 unexpected 4xx/5xx HTTP errors

---

## Known Issues to Investigate

### Issue #1: Teacher Redirect Loop (CRITICAL)
**Symptom:** Clicking sidebar module in teacher (ruddy) profile → redirects back to Portal  
**Hypothesis:** 
1. Module permission check in Portal.php or Side.php not recognizing teacher profile
2. `User('PROFILE')` returning unexpected value in module pages
3. Module pages have permission check that fails silently and redirects
4. $_ROSARIO['Menu'] not properly initialized after clicking module

**To debug:** 
- Add logging to Portal.php Dashboard() function to see when/why redirect happens
- Check if `User('PROFILE')` in each module page returns 'teacher'
- Verify $_ROSARIO['Menu'] persists across page navigation

---

## Report Back

After interactivity testing completes:

1. **Navigation Report**
   - Admin: X/X modules clickable
   - Teacher: X/X modules clickable (if X < expected, list which ones fail)
   - Parent: X/X modules clickable
   - Student: X/X modules clickable

2. **Error Summary**
   - JS console errors: [count]
   - PHP errors: [count]
   - Network 4xx/5xx: [count]
   - Redirect loops: [count] ← **CRITICAL**

3. **Screenshots**
   - Successful navigation (2-3 per profile)
   - Any redirect loops (all instances)
   - Any errors in console

4. **Recommendations**
   - If teacher redirect loop confirmed: trace where redirect happens in code
   - If forms broken: identify which form/field causes issue
   - If JS errors: provide error message + page context

---

**Estimated Time:** 45-60 minutes  
**Automation:** Playwright browser automation with screenshot capture on each major action

---

*Master prompt for OpenCode Agent MiniMax M2.7*  
*May 12, 2026*
