# Oppora Phase 1 — Acceptance and deployment notes

## Included

- Guided student onboarding with three tracked core actions: choose a programme, save a KCSE result slip, and complete an eligibility check.
- Dashboard progress and next-action prompt derived from the student's saved records.
- Optional profile preference reminder, explicitly separated from mandatory eligibility rules.
- Public Privacy & Help page with FAQs and a prototype/deployment notice.
- Programme verification status and source visibility on student programme pages.
- Admin verification queue for active programmes with missing sources or missing/older-than-365-days verification dates.
- New eligibility-result snapshots retain per-rule source label, URL and intake year. Existing result snapshots are not rewritten.
- CSRF-protected POST sign-out, CSRF token rotation at sign-in, password hash upgrade support, and no-store headers.

## Acceptance checks

| Area | Expected result |
|---|---|
| Student onboarding | Checklist state matches the student's preferred programme, saved slips and eligibility history. |
| Dashboard | Next action is the first incomplete core onboarding step. |
| Profile preferences | Shown as optional; only used to rank alternatives after mandatory eligibility checks. |
| Programme transparency | Shows missing, recent or older-than-365-days verification date and the stored source metadata. |
| Eligibility report | New reports show source label/URL/intake for each rule; older reports remain readable without fabricated source metadata. |
| Admin verification queue | Active programme records needing attention link to the programme editor. |
| Sign-out | Form submits POST with CSRF token; GET request to logout is rejected. |
| Privacy & Help | Explains manual grade entry, decision-support limits, and time-limited guidance-share link risk. |

## Required manual checks on XAMPP

1. Back up the database before installation or migration.
2. Use a student test account with no saved information and verify the onboarding path.
3. Add a preferred programme, result slip and eligibility report one at a time; verify progress after each action.
4. Add programme and rule source metadata as an administrator, create a new result, and verify the source snapshot on its report.
5. Open an older result and confirm absent source metadata is identified as not recorded in that report.
6. Confirm a programme with no verification date or an old date appears in the admin verification queue.
7. Confirm the sign-out POST works and GET is rejected.
8. Test responsive layouts and confirm role access/ownership checks still work.

## Not delivered in Phase 1

- OCR, native PDF/Excel report output, bulk catalogue import, advanced analytics, automated notifications, password reset/email verification, centralized distributed login throttling, formal privacy/legal approval, or KUCCPS integration.

The verification queue is a reminder based on saved metadata. It does not verify source authenticity, current admissions rules or placement outcomes.
