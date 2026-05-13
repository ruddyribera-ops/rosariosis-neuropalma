# NeuroPalma Theme — E2E Frontend Testing Procedure

> **Target:** RosarioSIS v13 @ `http://localhost:8080`
> **Theme:** NeuroPalma (custom CSS + modified Side.php + Portal.php)
> **Executor:** OpenCode Agent (MiniMax M2.7) via Chrome automation
> **Goal:** Verify every page renders correctly for all 4 user profiles

---

## 1. Test Accounts

| Profile  | Username | Password | What they see |
|----------|----------|----------|---------------|
| Admin    | `admin`  | `admin`  | All 14 modules, full CRUD, all config pages |
| Teacher  | `ruddy`  | `ruddy`  | Students (limited), Attendance (Take), Grades (Gradebook+Input), Scheduling (limited), School Info, Resources |
| Parent   | `parent` | `parent` | Student Info, Attendance Summary, Grades (view), Schedule, Billing, Resources |
| Student  | `student`| `student`| Own info, grades, schedule, attendance |

> **Note:** If `ruddy/ruddy` doesn't work, use the default `teacher/teacher` account.

---

## 2. Testing Methodology

### Approach: Automated Page Crawl + Screenshot + Assertion

For each user profile:
1. **Login** → verify dashboard renders
2. **Navigate to every menu page** → take screenshot + check for PHP errors
3. **Verify sidebar** → correct modules visible, collapsible behavior works
4. **Verify data tables** → render with proper styling when data exists
5. **Verify forms** → inputs render, selects populated, buttons visible
6. **Check console** → no JS errors, no 500s in network tab

### What Constitutes a PASS:
- Page loads (HTTP 200, no blank white page)
- No PHP fatal errors / warnings visible on page
- No "Access denied" when the profile SHOULD have access
- Sidebar shows correct modules for the profile
- Page title / header renders (`.header1` visible)
- Tables render with column headers if data exists
- Forms have visible input fields and submit buttons
- NeuroPalma CSS loads (check for `--np-green` custom property)
- No broken layout (sidebar overlapping content, elements off-screen)

### What Constitutes a FAIL:
- Blank page or PHP error dump
- "Access denied" or redirect to login on a page the profile should access
- Missing sidebar / broken navigation
- Unstyled page (raw HTML without CSS)
- JavaScript console errors that break functionality
- Content overflow / layout collapse
- Forms with missing or invisible inputs

---

## 3. Pre-Test Setup Checklist

Before running any tests:

```
[ ] Docker container running: docker ps | grep rosariosis
[ ] App accessible: curl -s http://localhost:8080 | grep "RosarioSIS"
[ ] Verify admin login works: POST to index.php with USERNAME=admin&PASSWORD=admin
[ ] Verify theme is NeuroPalma: check body class or stylesheet link
[ ] Clear browser cache / use incognito to avoid stale CSS
```

---

## 4. Complete Page Matrix

### 4.1 ADMIN PROFILE (username: `admin`, password: `admin`)

#### Dashboard & Portal
| # | Page | URL | Check |
|---|------|-----|-------|
| A-01 | Dashboard/Portal | `Modules.php?modname=misc/Portal.php` | Greeting, quick actions, stat cards, enrollment bars, activity feed |

#### Students Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-02 | Student Info | `Modules.php?modname=Students/Student.php` | Search form renders, student card grid on list view |
| A-03 | Student List | `Modules.php?modname=Students/Student.php&search_modfunc=list` | Card grid with avatars, names, grade levels |
| A-04 | Add a Student | `Modules.php?modname=Students/Student.php&include=General_Info&student_id=new` | Enrollment form with all fields |
| A-05 | Group Assign Info | `Modules.php?modname=Students/AssignOtherInfo.php` | Multi-select form |
| A-06 | Associate Parents | `Modules.php?modname=Students/AddUsers.php` | Parent association interface |
| A-07 | Advanced Report | `Modules.php?modname=Students/AdvancedReport.php` | Report builder with field selection |
| A-08 | Add/Drop Report | `Modules.php?modname=Students/AddDrop.php` | Date range form + results table |
| A-09 | Student Breakdown | `Modules.php?modname=Students/StudentBreakdown.php` | Chart/breakdown view |
| A-10 | Print Letters | `Modules.php?modname=Students/Letters.php` | Letter template editor |
| A-11 | Print Student Labels | `Modules.php?modname=Students/StudentLabels.php` | Label config form |
| A-12 | Print Student Info | `Modules.php?modname=Students/PrintStudentInfo.php` | Print options form |
| A-13 | Student Fields (Setup) | `Modules.php?modname=Students/StudentFields.php` | Field configuration table |
| A-14 | Enrollment Codes (Setup) | `Modules.php?modname=Students/EnrollmentCodes.php` | Code list table |
| A-15 | My Report | `Modules.php?modname=Custom/MyReport.php` | Custom report builder |
| A-16 | Create Parent Users | `Modules.php?modname=Custom/CreateParents.php` | Batch creation form |
| A-17 | Registration | `Modules.php?modname=Custom/Registration.php` | Registration config |
| A-18 | Remove Access | `Modules.php?modname=Custom/RemoveAccess.php` | Access removal form |

#### Users Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-19 | User Info | `Modules.php?modname=Users/User.php` | User search + user details |
| A-20 | Add a User | `Modules.php?modname=Users/User.php&staff_id=new` | New user form |
| A-21 | Associate Students | `Modules.php?modname=Users/AddStudents.php` | Student-parent linking |
| A-22 | My Preferences | `Modules.php?modname=Users/Preferences.php` | Preferences form |
| A-23 | User Profiles (Setup) | `Modules.php?modname=Users/Profiles.php` | Profile permissions matrix |
| A-24 | User Permissions (Setup) | `Modules.php?modname=Users/Exceptions.php` | Per-user permission overrides |
| A-25 | User Fields (Setup) | `Modules.php?modname=Users/UserFields.php` | Custom field configuration |
| A-26 | Notify Parents | `Modules.php?modname=Custom/NotifyParents.php` | Notification form |

#### Scheduling Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-27 | Student Schedule | `Modules.php?modname=Scheduling/Schedule.php` | Schedule grid/table |
| A-28 | Student Requests | `Modules.php?modname=Scheduling/Requests.php` | Request form |
| A-29 | Group Schedule | `Modules.php?modname=Scheduling/MassSchedule.php` | Bulk schedule form |
| A-30 | Group Requests | `Modules.php?modname=Scheduling/MassRequests.php` | Bulk request form |
| A-31 | Group Drops | `Modules.php?modname=Scheduling/MassDrops.php` | Bulk drop form |
| A-32 | Print Schedules | `Modules.php?modname=Scheduling/PrintSchedules.php` | PDF generation form |
| A-33 | Print Class Lists | `Modules.php?modname=Scheduling/PrintClassLists.php` | Class list print config |
| A-34 | Print Class Pictures | `Modules.php?modname=Scheduling/PrintClassPictures.php` | Photo grid config |
| A-35 | Print Requests | `Modules.php?modname=Scheduling/PrintRequests.php` | Request print form |
| A-36 | Schedule Report | `Modules.php?modname=Scheduling/ScheduleReport.php` | Schedule analysis table |
| A-37 | Requests Report | `Modules.php?modname=Scheduling/RequestsReport.php` | Request demand table |
| A-38 | Incomplete Schedules | `Modules.php?modname=Scheduling/IncompleteSchedules.php` | Unscheduled students list |
| A-39 | Add/Drop Report | `Modules.php?modname=Scheduling/AddDrop.php` | Schedule change log |
| A-40 | Courses (Setup) | `Modules.php?modname=Scheduling/Courses.php` | Course list + course period editor |
| A-41 | Run Scheduler | `Modules.php?modname=Scheduling/Scheduler.php` | Scheduler controls (DO NOT EXECUTE) |

#### Grades Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-42 | Report Cards | `Modules.php?modname=Grades/ReportCards.php` | PDF generation form |
| A-43 | Honor Roll | `Modules.php?modname=Grades/HonorRoll.php` | Honor roll list |
| A-44 | Transcripts | `Modules.php?modname=Grades/Transcripts.php` | Transcript generation form |
| A-45 | Student Grades | `Modules.php?modname=Grades/StudentGrades.php` | Per-student grade view |
| A-46 | Progress Reports | `Modules.php?modname=Grades/ProgressReports.php` | Progress report form |
| A-47 | Teacher Completion | `Modules.php?modname=Grades/TeacherCompletion.php` | Completion status table |
| A-48 | Grade Breakdown | `Modules.php?modname=Grades/GradeBreakdown.php` | Grade distribution table |
| A-49 | Final Grades | `Modules.php?modname=Grades/FinalGrades.php` | Final grade table |
| A-50 | GPA/Rank List | `Modules.php?modname=Grades/GPARankList.php&search_modfunc=list` | GPA bars + rank badges |
| A-51 | Configuration (Setup) | `Modules.php?modname=Grades/Configuration.php` | Grade config form |
| A-52 | Grading Scales (Setup) | `Modules.php?modname=Grades/ReportCardGrades.php` | Scale editor table |
| A-53 | Report Card Comments | `Modules.php?modname=Grades/ReportCardComments.php` | Comment editor |
| A-54 | Comment Codes | `Modules.php?modname=Grades/ReportCardCommentCodes.php` | Code editor table |
| A-55 | History Marking Periods | `Modules.php?modname=Grades/EditHistoryMarkingPeriods.php` | Historical MP editor |
| A-56 | Historical Grades | `Modules.php?modname=Grades/EditReportCardGrades.php` | Historical grade entry |
| A-57 | Mass Create Assignments | `Modules.php?modname=Grades/MassCreateAssignments.php` | Bulk assignment form |

#### Attendance Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-58 | Administration | `Modules.php?modname=Attendance/Administration.php` | Attendance grid |
| A-59 | Add Absences | `Modules.php?modname=Attendance/AddAbsences.php` | Bulk absence form |
| A-60 | Teacher Completion | `Modules.php?modname=Attendance/TeacherCompletion.php` | Completion status |
| A-61 | Average Daily | `Modules.php?modname=Attendance/Percent.php` | ADA statistics table |
| A-62 | Attendance Chart | `Modules.php?modname=Attendance/DailySummary.php` | Color-coded calendar |
| A-63 | Attendance Summary | `Modules.php?modname=Custom/AttendanceSummary.php` | Summary table |
| A-64 | Recalculate Daily | `Modules.php?modname=Attendance/FixDailyAttendance.php` | Recalc utility (DO NOT EXECUTE) |
| A-65 | Delete Duplicates | `Modules.php?modname=Attendance/DuplicateAttendance.php` | Cleanup utility (DO NOT EXECUTE) |
| A-66 | Attendance Codes (Setup) | `Modules.php?modname=Attendance/AttendanceCodes.php` | Code editor table |

#### School Setup Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-67 | Portal Notes | `Modules.php?modname=School_Setup/PortalNotes.php` | Note editor |
| A-68 | Portal Polls | `Modules.php?modname=School_Setup/PortalPolls.php` | Poll editor |
| A-69 | Calendars | `Modules.php?modname=School_Setup/Calendar.php` | Calendar grid |
| A-70 | Marking Periods | `Modules.php?modname=School_Setup/MarkingPeriods.php` | MP configuration |
| A-71 | Periods | `Modules.php?modname=School_Setup/Periods.php` | Period table |
| A-72 | Grade Levels | `Modules.php?modname=School_Setup/GradeLevels.php` | Grade level table |
| A-73 | School Information | `Modules.php?modname=School_Setup/Schools.php` | School info form |
| A-74 | Copy School | `Modules.php?modname=School_Setup/CopySchool.php` | Copy utility (DO NOT EXECUTE) |
| A-75 | School Fields | `Modules.php?modname=School_Setup/SchoolFields.php` | Custom field config |
| A-76 | Configuration | `Modules.php?modname=School_Setup/Configuration.php` | System config form |
| A-77 | Rollover | `Modules.php?modname=School_Setup/Rollover.php` | Year rollover (DO NOT EXECUTE) |
| A-78 | Access Log | `Modules.php?modname=School_Setup/AccessLog.php` | Login log table |

#### Eligibility Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-79 | Student Screen | `Modules.php?modname=Eligibility/Student.php` | Student activities view |
| A-80 | Add Activity | `Modules.php?modname=Eligibility/AddActivity.php` | Bulk activity form |
| A-81 | Student List | `Modules.php?modname=Eligibility/StudentList.php` | Eligibility report |
| A-82 | Teacher Completion | `Modules.php?modname=Eligibility/TeacherCompletion.php` | Completion status |
| A-83 | Activities (Setup) | `Modules.php?modname=Eligibility/Activities.php` | Activity editor |
| A-84 | Entry Times (Setup) | `Modules.php?modname=Eligibility/EntryTimes.php` | Time config |

#### Discipline Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-85 | Add Referral | `Modules.php?modname=Discipline/MakeReferral.php` | Referral form |
| A-86 | Referrals | `Modules.php?modname=Discipline/Referrals.php` | Referral list |
| A-87 | Category Breakdown | `Modules.php?modname=Discipline/CategoryBreakdown.php` | Breakdown chart |
| A-88 | Category over Time | `Modules.php?modname=Discipline/CategoryBreakdownTime.php` | Time series chart |
| A-89 | By Student Field | `Modules.php?modname=Discipline/StudentFieldBreakdown.php` | Field breakdown |
| A-90 | Discipline Log | `Modules.php?modname=Discipline/ReferralLog.php` | Log table |
| A-91 | Referral Form (Setup) | `Modules.php?modname=Discipline/DisciplineForm.php` | Form builder |

#### Food Service Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-92 | Accounts | `Modules.php?modname=Food_Service/Accounts.php` | Account list |
| A-93 | Statements | `Modules.php?modname=Food_Service/Statements.php` | Statement view |
| A-94 | Transactions | `Modules.php?modname=Food_Service/Transactions.php` | Transaction list |
| A-95 | Serve Meals | `Modules.php?modname=Food_Service/ServeMenus.php` | Meal serving interface |
| A-96 | Activity Report | `Modules.php?modname=Food_Service/ActivityReport.php` | Report table |
| A-97 | Transactions Report | `Modules.php?modname=Food_Service/TransactionsReport.php` | Transaction report |
| A-98 | Meal Reports | `Modules.php?modname=Food_Service/MenuReports.php` | Meal report |
| A-99 | Reminders | `Modules.php?modname=Food_Service/Reminders.php` | Reminder config |
| A-100 | Daily Menus | `Modules.php?modname=Food_Service/DailyMenus.php` | Menu editor |
| A-101 | Meal Items | `Modules.php?modname=Food_Service/MenuItems.php` | Item editor |
| A-102 | Meals | `Modules.php?modname=Food_Service/Menus.php` | Meal editor |
| A-103 | Kiosk Preview | `Modules.php?modname=Food_Service/Kiosk.php` | Kiosk display |

#### Student Billing Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-104 | Fees | `Modules.php?modname=Student_Billing/StudentFees.php` | Fee list |
| A-105 | Payments | `Modules.php?modname=Student_Billing/StudentPayments.php` | Payment list |
| A-106 | Mass Assign Fees | `Modules.php?modname=Student_Billing/MassAssignFees.php` | Bulk fee form |
| A-107 | Mass Assign Payments | `Modules.php?modname=Student_Billing/MassAssignPayments.php` | Bulk payment form |
| A-108 | Student Balances | `Modules.php?modname=Student_Billing/StudentBalances.php` | Balance table |
| A-109 | Daily Transactions | `Modules.php?modname=Student_Billing/DailyTransactions.php` | Transaction log |
| A-110 | Print Statements | `Modules.php?modname=Student_Billing/Statements.php` | Statement PDF form |

#### Accounting Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-111 | Incomes | `Modules.php?modname=Accounting/Incomes.php` | Income table |
| A-112 | Expenses | `Modules.php?modname=Accounting/Expenses.php` | Expense table |
| A-113 | Salaries | `Modules.php?modname=Accounting/Salaries.php` | Salary table |
| A-114 | Staff Payments | `Modules.php?modname=Accounting/StaffPayments.php` | Payment table |
| A-115 | Daily Transactions | `Modules.php?modname=Accounting/DailyTransactions.php` | Transaction log |
| A-116 | Staff Balances | `Modules.php?modname=Accounting/StaffBalances.php` | Balance table |
| A-117 | Print Statements | `Modules.php?modname=Accounting/Statements.php` | Statement PDF form |
| A-118 | Categories (Setup) | `Modules.php?modname=Accounting/Categories.php` | Category editor |

#### Resources Module
| # | Page | URL | Check |
|---|------|-----|-------|
| A-119 | Resources | `Modules.php?modname=Resources/Resources.php` | Resource list |

---

### 4.2 TEACHER PROFILE (username: `ruddy` or `teacher`, password: same)

#### Dashboard
| # | Page | URL | Check |
|---|------|-----|-------|
| T-01 | Dashboard/Portal | `Modules.php?modname=misc/Portal.php` | Teacher-specific greeting, quick actions, stat cards |

#### Students Module (Limited)
| # | Page | URL | Check |
|---|------|-----|-------|
| T-02 | Student Info | `Modules.php?modname=Students/Student.php` | Search + view (only students in teacher's classes) |
| T-03 | Student List | `Modules.php?modname=Students/Student.php&search_modfunc=list` | Card grid (limited to assigned students) |
| T-04 | Associated Parents | `Modules.php?modname=Students/AddUsers.php` | View parent associations |
| T-05 | Advanced Report | `Modules.php?modname=Students/AdvancedReport.php` | Report builder |
| T-06 | Print Student Labels | `Modules.php?modname=Students/StudentLabels.php` | Label config |
| T-07 | Print Letters | `Modules.php?modname=Students/Letters.php` | Letter editor |

#### Attendance Module (Limited)
| # | Page | URL | Check |
|---|------|-----|-------|
| T-08 | Take Attendance | `Modules.php?modname=Attendance/TakeAttendance.php` | Attendance entry form for teacher's class |
| T-09 | Attendance Chart | `Modules.php?modname=Attendance/DailySummary.php` | Color-coded calendar |

#### Grades Module (Gradebook Focus)
| # | Page | URL | Check |
|---|------|-----|-------|
| T-10 | Input Final Grades | `Modules.php?modname=Grades/InputFinalGrades.php` | Grade input form |
| T-11 | Report Cards | `Modules.php?modname=Grades/ReportCards.php` | Report card generation |
| T-12 | Grades (Gradebook) | `Modules.php?modname=Grades/Grades.php` | Gradebook grid |
| T-13 | Assignments | `Modules.php?modname=Grades/Assignments.php` | Assignment manager |
| T-14 | Anomalous Grades | `Modules.php?modname=Grades/AnomalousGrades.php` | Anomaly report |
| T-15 | Progress Reports | `Modules.php?modname=Grades/ProgressReports.php` | Progress reports |
| T-16 | Grade Breakdown | `Modules.php?modname=Grades/GradebookBreakdown.php` | Distribution chart |
| T-17 | Student Grades | `Modules.php?modname=Grades/StudentGrades.php` | Per-student view |
| T-18 | Final Grades | `Modules.php?modname=Grades/FinalGrades.php` | Final grade table |
| T-19 | GPA/Rank List | `Modules.php?modname=Grades/GPARankList.php&search_modfunc=list` | GPA list |
| T-20 | Configuration | `Modules.php?modname=Grades/Configuration.php` | Teacher grade config |
| T-21 | Grading Scales | `Modules.php?modname=Grades/ReportCardGrades.php` | Scale viewer |
| T-22 | Report Card Comments | `Modules.php?modname=Grades/ReportCardComments.php` | Comment editor |
| T-23 | Comment Codes | `Modules.php?modname=Grades/ReportCardCommentCodes.php` | Code viewer |

#### Scheduling Module (Limited)
| # | Page | URL | Check |
|---|------|-----|-------|
| T-24 | Schedule | `Modules.php?modname=Scheduling/Schedule.php` | Student schedule view |
| T-25 | Courses | `Modules.php?modname=Scheduling/Courses.php` | Course viewer |
| T-26 | Print Schedules | `Modules.php?modname=Scheduling/PrintSchedules.php` | PDF form |
| T-27 | Print Class Lists | `Modules.php?modname=Scheduling/PrintClassLists.php` | Class list config |
| T-28 | Print Class Pictures | `Modules.php?modname=Scheduling/PrintClassPictures.php` | Photo grid config |

#### School Setup (Limited)
| # | Page | URL | Check |
|---|------|-----|-------|
| T-29 | School Information | `Modules.php?modname=School_Setup/Schools.php` | School info (read-only) |
| T-30 | Calendars | `Modules.php?modname=School_Setup/Calendar.php` | Calendar view |
| T-31 | Marking Periods | `Modules.php?modname=School_Setup/MarkingPeriods.php` | MP view |
| T-32 | Periods | `Modules.php?modname=School_Setup/Periods.php` | Period view |

#### Users Module (Limited)
| # | Page | URL | Check |
|---|------|-----|-------|
| T-33 | User Info | `Modules.php?modname=Users/User.php` | Own user info |
| T-34 | My Preferences | `Modules.php?modname=Users/Preferences.php` | Personal preferences |

#### Other Modules (if enabled)
| # | Page | URL | Check |
|---|------|-----|-------|
| T-35 | Enter Eligibility | `Modules.php?modname=Eligibility/EnterEligibility.php` | Eligibility entry form |
| T-36 | Add Referral | `Modules.php?modname=Discipline/MakeReferral.php` | Discipline referral form |
| T-37 | Referrals | `Modules.php?modname=Discipline/Referrals.php` | Referral list |
| T-38 | Food Service Accounts | `Modules.php?modname=Food_Service/Accounts.php` | Account view |
| T-39 | Accounting Salaries | `Modules.php?modname=Accounting/Salaries.php` | Salary view |
| T-40 | Resources | `Modules.php?modname=Resources/Resources.php` | Resource list |

---

### 4.3 PARENT PROFILE (username: `parent`, password: `parent`)

| # | Page | URL | Check |
|---|------|-----|-------|
| P-01 | Dashboard/Portal | `Modules.php?modname=misc/Portal.php` | Parent-specific dashboard (uses default Dashboard() function) |
| P-02 | Student Info | `Modules.php?modname=Students/Student.php` | Child's info (read-only) |
| P-03 | Registration | `Modules.php?modname=Custom/Registration.php` | Self-registration form |
| P-04 | User Info | `Modules.php?modname=Users/User.php` | Own user info |
| P-05 | My Preferences | `Modules.php?modname=Users/Preferences.php` | Personal preferences |
| P-06 | Schedule | `Modules.php?modname=Scheduling/Schedule.php` | Child's schedule |
| P-07 | Student Requests | `Modules.php?modname=Scheduling/Requests.php` | Course requests |
| P-08 | Courses | `Modules.php?modname=Scheduling/Courses.php` | Course catalog |
| P-09 | Print Schedules | `Modules.php?modname=Scheduling/PrintSchedules.php` | PDF schedule |
| P-10 | Class Pictures | `Modules.php?modname=Scheduling/PrintClassPictures.php` | Photo grid |
| P-11 | Gradebook Grades | `Modules.php?modname=Grades/StudentGrades.php` | Child's grades |
| P-12 | Assignments | `Modules.php?modname=Grades/StudentAssignments.php` | Assignment list |
| P-13 | Final Grades | `Modules.php?modname=Grades/FinalGrades.php` | Final grades |
| P-14 | Report Cards | `Modules.php?modname=Grades/ReportCards.php` | Report card PDF |
| P-15 | Progress Reports | `Modules.php?modname=Grades/ProgressReports.php` | Progress PDF |
| P-16 | Transcripts | `Modules.php?modname=Grades/Transcripts.php` | Transcript PDF |
| P-17 | GPA/Class Rank | `Modules.php?modname=Grades/GPARankList.php&search_modfunc=list` | GPA view |
| P-18 | Daily Summary | `Modules.php?modname=Attendance/DailySummary.php` | Attendance calendar |
| P-19 | Student Screen (Elig) | `Modules.php?modname=Eligibility/Student.php` | Activities view |
| P-20 | Student List (Elig) | `Modules.php?modname=Eligibility/StudentList.php` | Eligibility list |
| P-21 | Referrals | `Modules.php?modname=Discipline/Referrals.php` | Discipline records |
| P-22 | School Information | `Modules.php?modname=School_Setup/Schools.php` | School info |
| P-23 | Calendars | `Modules.php?modname=School_Setup/Calendar.php` | Calendar |
| P-24 | Marking Periods | `Modules.php?modname=School_Setup/MarkingPeriods.php` | MP view |
| P-25 | Food Service Accts | `Modules.php?modname=Food_Service/Accounts.php` | Meal account |
| P-26 | Billing Fees | `Modules.php?modname=Student_Billing/StudentFees.php` | Fees view |
| P-27 | Billing Payments | `Modules.php?modname=Student_Billing/StudentPayments.php` | Payments |
| P-28 | Resources | `Modules.php?modname=Resources/Resources.php` | Resource list |

---

### 4.4 STUDENT PROFILE (username: `student`, password: `student`)

> **Note:** Student profile uses the same pages as Parent profile but with even more restrictions. Student sees only their OWN data. The sidebar uses parent menu entries by default (see Menu.php: students inherit parent menu + password change removal).

| # | Page | URL | Check |
|---|------|-----|-------|
| S-01 | Dashboard/Portal | `Modules.php?modname=misc/Portal.php` | Student dashboard (default Dashboard()) |
| S-02 | Student Info | `Modules.php?modname=Students/Student.php` | Own info (minimal) |
| S-03 | My Preferences | `Modules.php?modname=Users/Preferences.php` | Own preferences |
| S-04 | Schedule | `Modules.php?modname=Scheduling/Schedule.php` | Own schedule |
| S-05 | Gradebook Grades | `Modules.php?modname=Grades/StudentGrades.php` | Own grades |
| S-06 | Assignments | `Modules.php?modname=Grades/StudentAssignments.php` | Own assignments |
| S-07 | Final Grades | `Modules.php?modname=Grades/FinalGrades.php` | Own final grades |
| S-08 | Report Cards | `Modules.php?modname=Grades/ReportCards.php` | Own report card |
| S-09 | GPA/Class Rank | `Modules.php?modname=Grades/GPARankList.php&search_modfunc=list` | GPA view |
| S-10 | Daily Summary | `Modules.php?modname=Attendance/DailySummary.php` | Own attendance |
| S-11 | Calendars | `Modules.php?modname=School_Setup/Calendar.php` | School calendar |

---

## 5. Cross-Cutting Checks (All Profiles)

Run these checks for EVERY profile after completing the page matrix:

### 5.1 Sidebar Verification
```
[ ] Correct modules appear for the profile (no admin-only modules showing for teacher/parent/student)
[ ] Module collapsing works (click arrow to toggle sub-menu)
[ ] Active page is highlighted in sidebar
[ ] Active module auto-expands on page load
[ ] "More modules" toggle works (admin only — hides unused modules)
[ ] Badge counts display correctly (student count, user count, etc.)
[ ] Logout button visible and functional
[ ] User name and role displayed at bottom
```

### 5.2 Top Bar Verification
```
[ ] Menu link works
[ ] Student list link works (when applicable)
[ ] Print link works
[ ] Help link works
[ ] Logout link works
```

### 5.3 Responsive Layout
```
[ ] At 1200px width: full sidebar + content
[ ] At 900px width: sidebar collapses or overlays
[ ] At 768px width: mobile-friendly layout
[ ] At 480px width: no horizontal overflow
```

### 5.4 Theme Integrity
```
[ ] CSS custom properties load (--np-green, --np-bg, etc.)
[ ] Inter font loads (check font-family in computed styles)
[ ] No unstyled flash (FOUC)
[ ] Cards have rounded corners and shadows
[ ] Tables have proper header styling (uppercase, letter-spacing)
[ ] Buttons have hover states
[ ] Form inputs have proper borders and focus states
```

---

## 6. Execution Script for OpenCode Agent

### Login Function
```
For each profile:
1. Navigate to http://localhost:8080/index.php
2. Enter USERNAME and PASSWORD
3. Click "Log In" button
4. Verify redirect to Modules.php (not back to login)
5. Take screenshot: "login_{profile}.png"
```

### Page Test Function
```
For each page in the profile's matrix:
1. Navigate to http://localhost:8080/{URL}
2. Wait 2 seconds for page load
3. Check for PHP errors: search page text for "Fatal error", "Warning:", "Notice:", "Parse error"
4. Check for access denied: search for "Access denied" or "You are not authorized"
5. Check HTTP status (should be 200, not 500/403)
6. Take full-page screenshot: "{test_id}_{page_name}.png"
7. Check browser console for JS errors
8. Record result: PASS / FAIL + reason
```

### Logout Function
```
1. Navigate to http://localhost:8080/index.php?modfunc=logout
2. Verify redirect to login page
3. Take screenshot: "logout_{profile}.png"
```

---

## 7. Execution Order

```
Phase 1: Admin (119 pages)
  → Login as admin/admin
  → Run all A-01 through A-119
  → Check sidebar, top bar, responsive, theme
  → Logout

Phase 2: Teacher (40 pages)
  → Login as ruddy/ruddy (fallback: teacher/teacher)
  → Run all T-01 through T-40
  → CRITICAL: Verify teacher CANNOT access admin-only pages
  → Test these should return "Access denied" or redirect:
     - Modules.php?modname=School_Setup/Configuration.php
     - Modules.php?modname=Users/Profiles.php
     - Modules.php?modname=School_Setup/Rollover.php
  → Check sidebar shows only teacher-accessible modules
  → Logout

Phase 3: Parent (28 pages)
  → Login as parent/parent
  → Run all P-01 through P-28
  → CRITICAL: Verify parent sees ONLY their child's data
  → Check sidebar shows only parent-accessible modules
  → Logout

Phase 4: Student (11 pages)
  → Login as student/student
  → Run all S-01 through S-11
  → CRITICAL: Verify student sees ONLY own data
  → Check minimal sidebar
  → Logout

Phase 5: Negative Tests
  → For each non-admin profile, attempt to access 5 admin-only URLs
  → Verify proper denial (not a crash or blank page)
```

---

## 8. Output Format

For each test, record:

```json
{
  "test_id": "A-01",
  "profile": "admin",
  "page": "Dashboard/Portal",
  "url": "Modules.php?modname=misc/Portal.php",
  "status": "PASS|FAIL",
  "screenshot": "screenshots/A-01_dashboard.png",
  "errors": [],
  "notes": "",
  "timestamp": "2026-05-12T15:30:00"
}
```

Final summary report:
```
Total tests: 198 (119 admin + 40 teacher + 28 parent + 11 student)
Passed: X
Failed: Y
Blocked: Z
Critical failures: [list]
```

---

## 9. Known Issues to Watch For

1. **Teacher profile "unusable"** — reported by user. Investigate: sidebar rendering, dashboard content, module access
2. **CSP warning banner** on dashboard — cosmetic, not blocking
3. **Mixed language labels** — some RosarioSIS core strings may show in English if translation missing
4. **Empty grade levels** (e.g., "8th" with 0 students) — school data issue, not a theme bug
5. **Portal.php custom sections** — only render for admin/teacher; parent/student use default `Dashboard()` function which may not have NeuroPalma styling
6. **AJAX-loaded content** — some pages load content via AJAX (setInnerHTML); DOMContentLoaded doesn't re-fire, so JS-dependent UI may break

---

## 10. DANGER ZONES — DO NOT EXECUTE

These pages perform destructive actions. Only verify they RENDER — never click submit:

- `School_Setup/Rollover.php` — promotes all students to next year
- `School_Setup/CopySchool.php` — duplicates school data
- `Scheduling/Scheduler.php` — auto-schedules all students
- `Attendance/FixDailyAttendance.php` — recalculates all attendance
- `Attendance/DuplicateAttendance.php` — deletes attendance records
- `Custom/RemoveAccess.php` — revokes student/parent access
