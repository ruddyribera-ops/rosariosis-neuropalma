# RosarioSIS E2E Interactivity Test Results

**Generated:** 2026-05-13T01:31:21.334Z
**Base URL:** http://localhost:8080

## Summary

| Profile | Nav Pass | Nav Fail | Forms | Actions | Errors |
|---------|----------|----------|-------|---------|--------|
| admin | 9 | 1 | 3 | 0 | 1 |
| teacher | 10 | 4 | 3 | 2 | 1 |
| parent | 4 | 1 | 0 | 0 | 0 |
| student | 3 | 0 | 0 | 0 | 0 |
| **TOTAL** | **26** | **6** | | | **2** |

## Admin

### Navigation

| Module | Status | URL |
|--------|--------|-----|
| Students | pass | http://localhost:8080/Modules.php?modname=Students/Student.php |
| Attendance | pass | http://localhost:8080/Modules.php?modname=Attendance/Administration.php |
| Grades | pass | http://localhost:8080/Modules.php?modname=Grades/GPARankList.php |
| Scheduling | pass | http://localhost:8080/Modules.php?modname=Scheduling/Schedule.php |
| Users | pass | http://localhost:8080/Modules.php?modname=Users/User.php |
| School_Setup | pass | http://localhost:8080/Modules.php?modname=School_Setup/Calendar.php |
| Accounting | fail | elementHandle.scrollIntoViewIfNeeded: Timeout 30000ms exceeded.
Call log:
[2m  - attempting scroll into view action[22m
[2m    2 × waiting for element to be stable[22m
[2m      - element is not visible[22m
[2m    - retrying scroll into view action[22m
[2m    - waiting 20ms[22m
[2m    2 × waiting for element to be stable[22m
[2m      - element is not visible[22m
[2m    - retrying scroll into view action[22m
[2m      - waiting 100ms[22m
[2m    57 × waiting for element to be stable[22m
[2m       - element is not visible[22m
[2m     - retrying scroll into view action[22m
[2m       - waiting 500ms[22m
 |
| Users | pass | http://localhost:8080/Modules.php?modname=Users/User.php |
| School_Setup | pass | http://localhost:8080/Modules.php?modname=School_Setup/Calendar.php |
| Scheduling | pass | http://localhost:8080/Modules.php?modname=Scheduling/Schedule.php |

### Form Analysis

- **Users**: {"inputs":8,"selects":6,"buttons":5,"forms":2}
- **School_Setup**: {"forms":2,"inputElements":8}
- **Scheduling**: {"forms":2,"links":63,"buttons":5}

### Errors

| Type | URL | Message |
|------|-----|--------|
| nav_error | http://localhost:8080/Modules.php?modname=School_Setup/Calendar.php | Accounting: elementHandle.scrollIntoViewIfNeeded: Timeout 30000ms exceeded.
Call log:
[2m  - attempting scroll into view action[22m
[2m    2 × waiting for element to be stable[22m
[2m      - element is not visible[22m
[2m    - retrying scroll into view action[22m
[2m    - waiting 20ms[22m
[2m    2 × waiting for element to be stable[22m
[2m      - element is not visible[22m
[2m    - retrying scroll into view action[22m
[2m      - waiting 100ms[22m
[2m    57 × waiting for element to be stable[22m
[2m       - element is not visible[22m
[2m     - retrying scroll into view action[22m
[2m       - waiting 500ms[22m
 |

## Teacher

### Navigation

| Module | Status | URL |
|--------|--------|-----|
| Students | pass | http://localhost:8080/Modules.php?modname=Students/Student.php |
| Attendance | pass | http://localhost:8080/Modules.php?modname=Attendance/TakeAttendance.php |
| Grades | pass | http://localhost:8080/Modules.php?modname=Grades/Grades.php |
| Scheduling | pass | http://localhost:8080/Modules.php?modname=Scheduling/Schedule.php |
| Reports | fail | selector not found |
| School_Setup | pass | http://localhost:8080/Modules.php?modname=School_Setup/Calendar.php |
| sub:Grades | fail | selector not found |
| sub:Grades | fail | selector not found |
| sub:Students | fail | selector not found |
| Students | pass | http://localhost:8080/Modules.php?modname=Students/Student.php |
| Attendance | pass | http://localhost:8080/Modules.php?modname=Attendance/TakeAttendance.php |
| Grades | pass | http://localhost:8080/Modules.php?modname=Grades/Grades.php |
| Students | pass | http://localhost:8080/Modules.php?modname=Students/Student.php |
| Attendance | pass | http://localhost:8080/Modules.php?modname=Attendance/TakeAttendance.php |

### Form Analysis

- **Students**: {"inputs":9,"selects":6,"textareas":0,"buttons":5}
- **Attendance**: {"dateInputs":0,"totalInputs":2,"selects":4}
- **Grades**: {"inputs":2,"selects":4,"buttons":4,"links":62,"forms":1}

### Page Actions

| Action | Status | Detail |
|--------|--------|--------|
| click_first_link | fail | elementHandle.click: Timeout 30000ms exceeded.
Call log:
[2m  - attempting click action[22m
[2m    2 × waiting for element to be visible, enabled and stable[22m
[2m      - element is visible, enabled and stable[22m
[2m      - scrolling into view if needed[22m
[2m      - done scrolling[22m
[2m      - <svg viewBox="0 0 24 24">…</svg> from <a href="#!" title="Menú" class="BottomButton" id="BottomButtonMenu">…</a> subtree intercepts pointer events[22m
[2m    - retrying click action[22m
[2m    - waiting 20ms[22m
[2m    2 × waiting for element to be visible, enabled and stable[22m
[2m      - element is visible, enabled and stable[22m
[2m      - scrolling into view if needed[22m
[2m      - done scrolling[22m
[2m      - <svg viewBox="0 0 24 24">…</svg> from <a href="#!" title="Menú" class="BottomButton" id="BottomButtonMenu">…</a> subtree intercepts pointer events[22m
[2m    - retrying click action[22m
[2m      - waiting 100ms[22m
[2m    56 × waiting for element to be visible, enabled and stable[22m
[2m       - element is visible, enabled and stable[22m
[2m       - scrolling into view if needed[22m
[2m       - done scrolling[22m
[2m       - <svg viewBox="0 0 24 24">…</svg> from <a href="#!" title="Menú" class="BottomButton" id="BottomButtonMenu">…</a> subtree intercepts pointer events[22m
[2m     - retrying click action[22m
[2m       - waiting 500ms[22m
 |
| click_first_button | pass | http://localhost:8080/Modules.php?modname=Attendance/TakeAttendance.php |

### Errors

| Type | URL | Message |
|------|-----|--------|
| action_error | http://localhost:8080/Modules.php?modname=Students/Student.php | click_first_link: elementHandle.click: Timeout 30000ms exceeded.
Call log:
[2m  - attempting click action[22m
[2m    2 × waiting for element to be visible, enabled and stable[22m
[2m      - element is visible, enabled and stable[22m
[2m      - scrolling into view if needed[22m
[2m      - done scrolling[22m
[2m      - <svg viewBox="0 0 24 24">…</svg> from <a href="#!" title="Menú" class="BottomButton" id="BottomButtonMenu">…</a> subtree intercepts pointer events[22m
[2m    - retrying click action[22m
[2m    - waiting 20ms[22m
[2m    2 × waiting for element to be visible, enabled and stable[22m
[2m      - element is visible, enabled and stable[22m
[2m      - scrolling into view if needed[22m
[2m      - done scrolling[22m
[2m      - <svg viewBox="0 0 24 24">…</svg> from <a href="#!" title="Menú" class="BottomButton" id="BottomButtonMenu">…</a> subtree intercepts pointer events[22m
[2m    - retrying click action[22m
[2m      - waiting 100ms[22m
[2m    56 × waiting for element to be visible, enabled and stable[22m
[2m       - element is visible, enabled and stable[22m
[2m       - scrolling into view if needed[22m
[2m       - done scrolling[22m
[2m       - <svg viewBox="0 0 24 24">…</svg> from <a href="#!" title="Menú" class="BottomButton" id="BottomButtonMenu">…</a> subtree intercepts pointer events[22m
[2m     - retrying click action[22m
[2m       - waiting 500ms[22m
 |

## Parent

### Navigation

| Module | Status | URL |
|--------|--------|-----|
| Students | pass | http://localhost:8080/Modules.php?modname=Students/Student.php |
| Attendance | pass | http://localhost:8080/Modules.php?modname=Attendance/DailySummary.php |
| Grades | pass | http://localhost:8080/Modules.php?modname=Grades/StudentGrades.php |
| Scheduling | pass | http://localhost:8080/Modules.php?modname=Scheduling/Schedule.php |
| Reports | fail | selector not found |

## Student

### Navigation

| Module | Status | URL |
|--------|--------|-----|
| Students | pass | http://localhost:8080/Modules.php?modname=Students/Student.php |
| Attendance | pass | http://localhost:8080/Modules.php?modname=Attendance/DailySummary.php |
| Grades | pass | http://localhost:8080/Modules.php?modname=Grades/StudentGrades.php |

## Screenshots

Screenshots saved to: `D:\Projects\opencode-power-setup\rosariosis-app\e2e_interactivity_results\screenshots`

## Legend

- **Nav Pass/Fail**: Module navigation click success/failure
- **Forms**: Form element counts on various pages
- **Actions**: Page action tests (clicking links, buttons)
- **Errors**: PHP errors, redirect loops, HTTP errors, navigation errors

