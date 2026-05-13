# E2E Frontend Testing — Agent Prompt

Paste this entire block as the prompt for your OpenCode Agent.

---

## PROMPT START

You are an E2E frontend testing agent. Your job is to systematically test every page of a RosarioSIS school management system running at `http://localhost:8080` and report which pages render correctly and which are broken.

The app uses a custom theme called "NeuroPalma". Three files were recently redesigned: the sidebar (`Side.php`), the dashboard (`modules/misc/Portal.php`), and the stylesheet (`assets/themes/NeuroPalma/stylesheet.css`). You must verify that nothing is broken across all 4 user profiles.

Read the full testing procedure at:
```
D:\Projects\opencode-power-setup\rosariosis-app\E2E_TESTING_PROCEDURE.md
```

### WHAT TO DO

Execute the testing procedure in 4 phases. For each phase, log in as the specified user, visit every URL in that phase's page matrix, take a screenshot, check for errors, and record the result.

### PHASE 1: ADMIN (login: admin / admin)

Navigate to `http://localhost:8080/index.php`, log in with username `admin` and password `admin`. Verify you reach the dashboard. Then visit each of these URLs in order (always prepend `http://localhost:8080/`). For each page: take a screenshot, check the page text for PHP errors (`Fatal error`, `Warning:`, `Parse error`), check for blank pages, and check browser console for JavaScript errors.

```
ADMIN PAGES (119 total):

A-01  Modules.php?modname=misc/Portal.php
A-02  Modules.php?modname=Students/Student.php
A-03  Modules.php?modname=Students/Student.php&search_modfunc=list
A-04  Modules.php?modname=Students/Student.php&include=General_Info&student_id=new
A-05  Modules.php?modname=Students/AssignOtherInfo.php
A-06  Modules.php?modname=Students/AddUsers.php
A-07  Modules.php?modname=Students/AdvancedReport.php
A-08  Modules.php?modname=Students/AddDrop.php
A-09  Modules.php?modname=Students/StudentBreakdown.php
A-10  Modules.php?modname=Students/Letters.php
A-11  Modules.php?modname=Students/StudentLabels.php
A-12  Modules.php?modname=Students/PrintStudentInfo.php
A-13  Modules.php?modname=Students/StudentFields.php
A-14  Modules.php?modname=Students/EnrollmentCodes.php
A-15  Modules.php?modname=Custom/MyReport.php
A-16  Modules.php?modname=Custom/CreateParents.php
A-17  Modules.php?modname=Custom/Registration.php
A-18  Modules.php?modname=Custom/RemoveAccess.php
A-19  Modules.php?modname=Users/User.php
A-20  Modules.php?modname=Users/User.php&staff_id=new
A-21  Modules.php?modname=Users/AddStudents.php
A-22  Modules.php?modname=Users/Preferences.php
A-23  Modules.php?modname=Users/Profiles.php
A-24  Modules.php?modname=Users/Exceptions.php
A-25  Modules.php?modname=Users/UserFields.php
A-26  Modules.php?modname=Custom/NotifyParents.php
A-27  Modules.php?modname=Scheduling/Schedule.php
A-28  Modules.php?modname=Scheduling/Requests.php
A-29  Modules.php?modname=Scheduling/MassSchedule.php
A-30  Modules.php?modname=Scheduling/MassRequests.php
A-31  Modules.php?modname=Scheduling/MassDrops.php
A-32  Modules.php?modname=Scheduling/PrintSchedules.php
A-33  Modules.php?modname=Scheduling/PrintClassLists.php
A-34  Modules.php?modname=Scheduling/PrintClassPictures.php
A-35  Modules.php?modname=Scheduling/PrintRequests.php
A-36  Modules.php?modname=Scheduling/ScheduleReport.php
A-37  Modules.php?modname=Scheduling/RequestsReport.php
A-38  Modules.php?modname=Scheduling/IncompleteSchedules.php
A-39  Modules.php?modname=Scheduling/AddDrop.php
A-40  Modules.php?modname=Scheduling/Courses.php
A-41  Modules.php?modname=Scheduling/Scheduler.php
A-42  Modules.php?modname=Grades/ReportCards.php
A-43  Modules.php?modname=Grades/HonorRoll.php
A-44  Modules.php?modname=Grades/Transcripts.php
A-45  Modules.php?modname=Grades/StudentGrades.php
A-46  Modules.php?modname=Grades/ProgressReports.php
A-47  Modules.php?modname=Grades/TeacherCompletion.php
A-48  Modules.php?modname=Grades/GradeBreakdown.php
A-49  Modules.php?modname=Grades/FinalGrades.php
A-50  Modules.php?modname=Grades/GPARankList.php&search_modfunc=list
A-51  Modules.php?modname=Grades/Configuration.php
A-52  Modules.php?modname=Grades/ReportCardGrades.php
A-53  Modules.php?modname=Grades/ReportCardComments.php
A-54  Modules.php?modname=Grades/ReportCardCommentCodes.php
A-55  Modules.php?modname=Grades/EditHistoryMarkingPeriods.php
A-56  Modules.php?modname=Grades/EditReportCardGrades.php
A-57  Modules.php?modname=Grades/MassCreateAssignments.php
A-58  Modules.php?modname=Attendance/Administration.php
A-59  Modules.php?modname=Attendance/AddAbsences.php
A-60  Modules.php?modname=Attendance/TeacherCompletion.php
A-61  Modules.php?modname=Attendance/Percent.php
A-62  Modules.php?modname=Attendance/DailySummary.php
A-63  Modules.php?modname=Custom/AttendanceSummary.php
A-64  Modules.php?modname=Attendance/FixDailyAttendance.php
A-65  Modules.php?modname=Attendance/DuplicateAttendance.php
A-66  Modules.php?modname=Attendance/AttendanceCodes.php
A-67  Modules.php?modname=School_Setup/PortalNotes.php
A-68  Modules.php?modname=School_Setup/PortalPolls.php
A-69  Modules.php?modname=School_Setup/Calendar.php
A-70  Modules.php?modname=School_Setup/MarkingPeriods.php
A-71  Modules.php?modname=School_Setup/Periods.php
A-72  Modules.php?modname=School_Setup/GradeLevels.php
A-73  Modules.php?modname=School_Setup/Schools.php
A-74  Modules.php?modname=School_Setup/CopySchool.php
A-75  Modules.php?modname=School_Setup/SchoolFields.php
A-76  Modules.php?modname=School_Setup/Configuration.php
A-77  Modules.php?modname=School_Setup/Rollover.php
A-78  Modules.php?modname=School_Setup/AccessLog.php
A-79  Modules.php?modname=Eligibility/Student.php
A-80  Modules.php?modname=Eligibility/AddActivity.php
A-81  Modules.php?modname=Eligibility/StudentList.php
A-82  Modules.php?modname=Eligibility/TeacherCompletion.php
A-83  Modules.php?modname=Eligibility/Activities.php
A-84  Modules.php?modname=Eligibility/EntryTimes.php
A-85  Modules.php?modname=Discipline/MakeReferral.php
A-86  Modules.php?modname=Discipline/Referrals.php
A-87  Modules.php?modname=Discipline/CategoryBreakdown.php
A-88  Modules.php?modname=Discipline/CategoryBreakdownTime.php
A-89  Modules.php?modname=Discipline/StudentFieldBreakdown.php
A-90  Modules.php?modname=Discipline/ReferralLog.php
A-91  Modules.php?modname=Discipline/DisciplineForm.php
A-92  Modules.php?modname=Food_Service/Accounts.php
A-93  Modules.php?modname=Food_Service/Statements.php
A-94  Modules.php?modname=Food_Service/Transactions.php
A-95  Modules.php?modname=Food_Service/ServeMenus.php
A-96  Modules.php?modname=Food_Service/ActivityReport.php
A-97  Modules.php?modname=Food_Service/TransactionsReport.php
A-98  Modules.php?modname=Food_Service/MenuReports.php
A-99  Modules.php?modname=Food_Service/Reminders.php
A-100 Modules.php?modname=Food_Service/DailyMenus.php
A-101 Modules.php?modname=Food_Service/MenuItems.php
A-102 Modules.php?modname=Food_Service/Menus.php
A-103 Modules.php?modname=Food_Service/Kiosk.php
A-104 Modules.php?modname=Student_Billing/StudentFees.php
A-105 Modules.php?modname=Student_Billing/StudentPayments.php
A-106 Modules.php?modname=Student_Billing/MassAssignFees.php
A-107 Modules.php?modname=Student_Billing/MassAssignPayments.php
A-108 Modules.php?modname=Student_Billing/StudentBalances.php
A-109 Modules.php?modname=Student_Billing/DailyTransactions.php
A-110 Modules.php?modname=Student_Billing/Statements.php
A-111 Modules.php?modname=Accounting/Incomes.php
A-112 Modules.php?modname=Accounting/Expenses.php
A-113 Modules.php?modname=Accounting/Salaries.php
A-114 Modules.php?modname=Accounting/StaffPayments.php
A-115 Modules.php?modname=Accounting/DailyTransactions.php
A-116 Modules.php?modname=Accounting/StaffBalances.php
A-117 Modules.php?modname=Accounting/Statements.php
A-118 Modules.php?modname=Accounting/Categories.php
A-119 Modules.php?modname=Resources/Resources.php
```

After completing all admin pages, log out by navigating to `http://localhost:8080/index.php?modfunc=logout`.

### PHASE 2: TEACHER (login: ruddy / ruddy — if that fails, try teacher / teacher)

Log in, then visit each URL:

```
TEACHER PAGES (40 total):

T-01  Modules.php?modname=misc/Portal.php
T-02  Modules.php?modname=Students/Student.php
T-03  Modules.php?modname=Students/Student.php&search_modfunc=list
T-04  Modules.php?modname=Students/AddUsers.php
T-05  Modules.php?modname=Students/AdvancedReport.php
T-06  Modules.php?modname=Students/StudentLabels.php
T-07  Modules.php?modname=Students/Letters.php
T-08  Modules.php?modname=Attendance/TakeAttendance.php
T-09  Modules.php?modname=Attendance/DailySummary.php
T-10  Modules.php?modname=Grades/InputFinalGrades.php
T-11  Modules.php?modname=Grades/ReportCards.php
T-12  Modules.php?modname=Grades/Grades.php
T-13  Modules.php?modname=Grades/Assignments.php
T-14  Modules.php?modname=Grades/AnomalousGrades.php
T-15  Modules.php?modname=Grades/ProgressReports.php
T-16  Modules.php?modname=Grades/GradebookBreakdown.php
T-17  Modules.php?modname=Grades/StudentGrades.php
T-18  Modules.php?modname=Grades/FinalGrades.php
T-19  Modules.php?modname=Grades/GPARankList.php&search_modfunc=list
T-20  Modules.php?modname=Grades/Configuration.php
T-21  Modules.php?modname=Grades/ReportCardGrades.php
T-22  Modules.php?modname=Grades/ReportCardComments.php
T-23  Modules.php?modname=Grades/ReportCardCommentCodes.php
T-24  Modules.php?modname=Scheduling/Schedule.php
T-25  Modules.php?modname=Scheduling/Courses.php
T-26  Modules.php?modname=Scheduling/PrintSchedules.php
T-27  Modules.php?modname=Scheduling/PrintClassLists.php
T-28  Modules.php?modname=Scheduling/PrintClassPictures.php
T-29  Modules.php?modname=School_Setup/Schools.php
T-30  Modules.php?modname=School_Setup/Calendar.php
T-31  Modules.php?modname=School_Setup/MarkingPeriods.php
T-32  Modules.php?modname=School_Setup/Periods.php
T-33  Modules.php?modname=Users/User.php
T-34  Modules.php?modname=Users/Preferences.php
T-35  Modules.php?modname=Eligibility/EnterEligibility.php
T-36  Modules.php?modname=Discipline/MakeReferral.php
T-37  Modules.php?modname=Discipline/Referrals.php
T-38  Modules.php?modname=Food_Service/Accounts.php
T-39  Modules.php?modname=Accounting/Salaries.php
T-40  Modules.php?modname=Resources/Resources.php
```

After teacher pages, run 5 NEGATIVE TESTS — these URLs should return "Access denied" or redirect, NOT render the full page:
```
NEG-T1  Modules.php?modname=School_Setup/Configuration.php
NEG-T2  Modules.php?modname=Users/Profiles.php
NEG-T3  Modules.php?modname=School_Setup/Rollover.php
NEG-T4  Modules.php?modname=Students/StudentFields.php
NEG-T5  Modules.php?modname=Accounting/Incomes.php
```

Log out.

### PHASE 3: PARENT (login: parent / parent)

```
PARENT PAGES (28 total):

P-01  Modules.php?modname=misc/Portal.php
P-02  Modules.php?modname=Students/Student.php
P-03  Modules.php?modname=Custom/Registration.php
P-04  Modules.php?modname=Users/User.php
P-05  Modules.php?modname=Users/Preferences.php
P-06  Modules.php?modname=Scheduling/Schedule.php
P-07  Modules.php?modname=Scheduling/Requests.php
P-08  Modules.php?modname=Scheduling/Courses.php
P-09  Modules.php?modname=Scheduling/PrintSchedules.php
P-10  Modules.php?modname=Scheduling/PrintClassPictures.php
P-11  Modules.php?modname=Grades/StudentGrades.php
P-12  Modules.php?modname=Grades/StudentAssignments.php
P-13  Modules.php?modname=Grades/FinalGrades.php
P-14  Modules.php?modname=Grades/ReportCards.php
P-15  Modules.php?modname=Grades/ProgressReports.php
P-16  Modules.php?modname=Grades/Transcripts.php
P-17  Modules.php?modname=Grades/GPARankList.php&search_modfunc=list
P-18  Modules.php?modname=Attendance/DailySummary.php
P-19  Modules.php?modname=Eligibility/Student.php
P-20  Modules.php?modname=Eligibility/StudentList.php
P-21  Modules.php?modname=Discipline/Referrals.php
P-22  Modules.php?modname=School_Setup/Schools.php
P-23  Modules.php?modname=School_Setup/Calendar.php
P-24  Modules.php?modname=School_Setup/MarkingPeriods.php
P-25  Modules.php?modname=Food_Service/Accounts.php
P-26  Modules.php?modname=Student_Billing/StudentFees.php
P-27  Modules.php?modname=Student_Billing/StudentPayments.php
P-28  Modules.php?modname=Resources/Resources.php
```

Log out.

### PHASE 4: STUDENT (login: student / student)

```
STUDENT PAGES (11 total):

S-01  Modules.php?modname=misc/Portal.php
S-02  Modules.php?modname=Students/Student.php
S-03  Modules.php?modname=Users/Preferences.php
S-04  Modules.php?modname=Scheduling/Schedule.php
S-05  Modules.php?modname=Grades/StudentGrades.php
S-06  Modules.php?modname=Grades/StudentAssignments.php
S-07  Modules.php?modname=Grades/FinalGrades.php
S-08  Modules.php?modname=Grades/ReportCards.php
S-09  Modules.php?modname=Grades/GPARankList.php&search_modfunc=list
S-10  Modules.php?modname=Attendance/DailySummary.php
S-11  Modules.php?modname=School_Setup/Calendar.php
```

Log out.

### HOW TO TEST EACH PAGE

For every single URL in the lists above, do exactly this:

1. Navigate to `http://localhost:8080/{URL}`
2. Wait 2 seconds for the page to fully load
3. Read the page text and search for these error strings:
   - `Fatal error` — PHP crash
   - `Warning:` — PHP warning
   - `Parse error` — PHP syntax error
   - `Access denied` — permission problem (only a FAIL if the profile SHOULD have access)
   - `You are not authorized` — permission redirect
4. Check if the page is blank (no visible content in the main content area)
5. Check if the sidebar rendered (look for navigation links on the left side)
6. Take a screenshot and save it with the test ID as filename (e.g., `A-01.png`, `T-15.png`)
7. Check the browser console for JavaScript errors
8. Record the result

### DANGER — DO NOT CLICK SUBMIT ON THESE PAGES

These pages perform destructive operations. You may VISIT them to verify they render, but NEVER click any submit/execute/run button:

- `School_Setup/Rollover.php` — promotes all students, irreversible
- `School_Setup/CopySchool.php` — duplicates school data
- `Scheduling/Scheduler.php` — auto-schedules all students
- `Attendance/FixDailyAttendance.php` — recalculates attendance
- `Attendance/DuplicateAttendance.php` — deletes records
- `Custom/RemoveAccess.php` — revokes user access

### SIDEBAR CHECKS (do once per profile after page crawl)

For each profile, verify:
1. Only the correct modules appear in the sidebar for that profile
2. Clicking the arrow next to a module expands/collapses its sub-menu
3. The currently active page is highlighted
4. The user's name and role appear at the bottom of the sidebar
5. The logout button (⏻) is visible and clickable

### OUTPUT FORMAT

After completing all 4 phases, write a summary report as a markdown file at:
```
D:\Projects\opencode-power-setup\rosariosis-app\E2E_TEST_RESULTS.md
```

The report must contain:

1. **Summary table:**
```
| Profile  | Total | Pass | Fail | Blocked |
|----------|-------|------|------|---------|
| Admin    | 119   |      |      |         |
| Teacher  | 40    |      |      |         |
| Parent   | 28    |      |      |         |
| Student  | 11    |      |      |         |
| TOTAL    | 198   |      |      |         |
```

2. **Failed tests detail** — for each FAIL, include:
   - Test ID (e.g., T-08)
   - Profile
   - URL
   - What went wrong (PHP error text, blank page, broken layout, JS error, etc.)
   - Screenshot reference

3. **Sidebar check results** per profile (PASS/FAIL + issues found)

4. **Negative test results** (did admin-only pages properly deny access to teacher?)

5. **Critical issues list** — anything that makes a page completely unusable, ordered by severity

### IMPORTANT RULES

- Do NOT modify any files. This is a READ-ONLY testing pass.
- Do NOT click submit, save, delete, or execute buttons. Only navigate and observe.
- Do NOT create new students, users, or any data.
- If a login fails, record it as BLOCKED and try the fallback credentials.
- If a page takes more than 10 seconds to load, record it as BLOCKED with "timeout".
- Save all screenshots to `D:\Projects\opencode-power-setup\rosariosis-app\e2e_screenshots\`
- Create the screenshots directory if it doesn't exist.
- Work through all 198 pages systematically. Do not skip any.
- Be thorough but efficient. Batch screenshots where possible.

## PROMPT END
