# Manual verification checklist

This checklist follows the 37-case verification approach in the supplied Chapter 5 draft. Run it on the target XAMPP installation after importing the schema and demo data. Record the actual result, pass/fail, evidence screenshot and any retest in the project report; the build itself does not claim these browser/database tests have already passed.

| Case | Test | Expected result |
|---|---|---|
| TC01 | Register a new student with a valid email and matching password | Account and student profile row are created; password is a bcrypt hash |
| TC02 | Register with duplicate email, short password, mismatch or invalid email | Request is rejected with a clear message; no duplicate account |
| TC03 | Sign in with a valid student account | Student overview opens |
| TC04 | Sign in with an invalid email/password | Generic invalid-credentials message; no session is created |
| TC05 | Create a profile with subjects, interests, career areas and work types | All selected preferences are stored |
| TC06 | Edit the profile and preferred programme | Updated values are shown after reload |
| TC07 | Browse programmes and institutions | Search/filter works; programme detail shows institution and recorded rules |
| TC08 | Save a preferred programme | Student's preferred programme is persisted |
| TC09 | Upload a valid PDF/JPG/PNG slip with mean and subject grades | File and validated grade rows are saved |
| TC10 | Upload invalid file type, oversized file, invalid/missing grade or duplicate subject | Upload is rejected; no slip/grade rows are saved |
| TC11 | Check a profile that meets every demo-programme requirement | `Eligible` result and met-rule explanations are saved |
| TC12 | Check a grade exactly at its minimum threshold | Requirement is treated as met |
| TC13 | Check a grade one grade band below the minimum | Requirement is treated as not met |
| TC14 | Omit a required subject | Missing subject is listed as an unmet requirement |
| TC15 | Run an ineligible check with alternatives in the demo catalogue | Only alternatives whose mandatory rules are met appear; interest tags only affect ranking |
| TC16 | Open the explained eligibility result | Programme, institution, each requirement, required grade, obtained grade and reason are shown |
| TC17 | Re-check after changing grades/rules | New report is added; previous report remains unchanged |
| TC18 | Sign out as student and use browser Back | Protected pages cannot be reopened without signing in |
| TC19 | Sign in using the pre-provisioned administrator | Administrator dashboard opens |
| TC20 | Add a programme to an existing institution | Programme is saved and becomes visible to students when active |
| TC21 | Update programme details | Updated values appear in administrator and student views |
| TC22 | Add an institution | Institution row is saved |
| TC23 | Update institution details | Updated name/location/website appear in catalogue |
| TC24 | Add mean-grade and subject-specific rules | Rule rows are saved with grade references and source metadata |
| TC25 | Change a requirement and run a new eligibility check | New check uses the updated rule; old report snapshot stays the same |
| TC26 | Submit incomplete/duplicate administrator data | Save is rejected with clear feedback |
| TC27 | Compare programme usage report with a database count | Programme check counts match for the chosen date range |
| TC28 | Create known failures for multiple rules and inspect report | Most-failed rule is reported with expected count |
| TC29 | Sign out as administrator | Administrator session ends |
| TC30 | Sign in as student and manually open administrator routes | Access is refused or redirected; no admin data is changed |
| TC31 | Try to access another student's report or slip by changing its ID | Access is refused; other student's data is not exposed |
| TC32 | Open student-only routes without a session | Redirect to sign-in |
| TC33 | Inspect `accounts.password_hash` in phpMyAdmin | Hash is present; plain-text password is not stored or displayed |
| TC34 | Leave a signed-in session idle longer than configured timeout | Session expires and user must sign in again |
| TC35 | Measure eligibility-check time for five repeated checks | Each response should meet the Chapter 4 target of 5 seconds or less on the test environment |
| TC36 | Check phone and desktop sizes in Chrome, Firefox and Edge | No horizontal overflow, overlap or loss of core function |
| TC37 | Ask students/career masters to use an explained report and complete the acceptance questionnaire | Record participant count and responses; do not infer usability from developer testing alone |

## Boundary test profiles from the project draft

The original Chapter 5 draft proposes TP1 (clearly eligible), TP2 (exact threshold), TP3 (one grade below) and TP4 (invalid grade or missing required subject). Use the illustrative demo thresholds only for software testing. Replace the sample grades/rules with the verified programme data used in the final academic report.
