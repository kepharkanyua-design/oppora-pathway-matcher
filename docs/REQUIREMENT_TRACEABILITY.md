# Requirements traceability (Chapter 4 → Oppora build)

| Requirement IDs | Implemented function | Location |
|---|---|---|
| FR-S01, FR-S09, FR-S16, FR-S23 | Student registration, credential validation, confirmation and account storage | `app/auth.php`, `app/pages/register.php` |
| FR-S02, FR-S10 | Student sign-in and login validation | `app/auth.php`, `app/pages/login.php` |
| FR-S03, FR-S04, FR-S24 | Create/edit student profile and persist preferences | `app/pages/profile.php`, tables `students`, `profile_*` |
| FR-S05, FR-S21 | Browse programmes and view institution details | `app/pages/programmes.php`, `app/pages/programme.php` |
| FR-S06, FR-S25 | Save preferred programme | `app/pages/profile.php`, `app/pages/programme.php` |
| FR-S07, FR-S11, FR-S17, FR-S26 | Upload slip, validate file/grades and save validated grades | `app/pages/upload.php`, `app/services/eligibility.php` |
| FR-S12, FR-S13, FR-S15, FR-S18, FR-S19, FR-S27 | Compare grades, identify unmet rules and create explained report | `app/pages/check.php`, `app/pages/result.php`, `eligibility_results`, `unmet_requirements` |
| FR-S14, FR-S20, FR-S28 | Match eligible alternative programmes and save ranked recommendations | `app/services/eligibility.php`, `recommended_alternatives` |
| FR-S22 | View earlier eligibility reports | `app/pages/history.php` |
| FR-S08 | Student sign-out | `app/pages/logout.php` |
| FR-A01, FR-A10 | Pre-provisioned administrator sign-in and validation | `scripts/create_admin.php`, `app/auth.php` |
| FR-A02, FR-A03, FR-A11, FR-A15, FR-A19 | Add/update programme information | `app/pages/admin-programmes.php`, `programmes` |
| FR-A04, FR-A05, FR-A20 | Add/update institutions | `app/pages/admin-institutions.php`, `universities` |
| FR-A06, FR-A07, FR-A11, FR-A12, FR-A16, FR-A21 | Add/update programme mean/subject requirements | `app/pages/admin-requirements.php`, `programme_requirements` |
| FR-A08, FR-A13, FR-A14, FR-A17, FR-A18 | Usage counts and most-failed requirements | `app/pages/admin-dashboard.php`, `eligibility_results`, `unmet_requirements` |
| FR-A09 | Administrator sign-out | `app/pages/logout.php` |

## Chapter 4 restrictions

| Restriction | Control in this build |
|---|---|
| Student cannot edit programme rules | Admin pages require role `admin`; server-side check in every page controller |
| Student cannot view another student's profile, slips or reports | Session-derived `student_id` on every student query; download and report routes verify ownership |
| Student cannot edit an eligibility outcome | No update route; each check inserts a new report |
| Administrator cannot view passwords | Only password hashes are stored; no administrator screen queries or displays them |
| Administrator cannot edit student results or outcomes | No admin write pages exist for those tables |
| Unregistered user cannot access protected pages | Session authentication guard redirects to sign-in |
| Invalid files or grades cannot be checked | Upload MIME/size validation and server-side grade validation before persistence |
| Interests cannot override mandatory requirements | Alternative candidate eligibility is evaluated before profile-fit scoring |

## Non-functional requirements

| NFR | Implementation |
|---|---|
| NFR-01 Accuracy | Grade-point comparisons, explicit rule evaluation, missing-subject handling and saved rule snapshot |
| NFR-02 Security | bcrypt, role-based access, CSRF tokens, prepared statements, session timeout, upload validation, ownership checks |
| NFR-03 Performance | Indexed student/programme/date lookup paths and lightweight eligibility calculations; benchmark on the target server |
| NFR-04 Usability | Responsive pages, plain-language explanations, named subjects/grades and explicit validation messages |
| NFR-05 Availability | Supported PHP/MySQL stack and controlled session handling; actual uptime depends on deployment |
| NFR-06 Reliability | Transactions, foreign keys, deterministic rules, immutable result snapshots and documented export procedure |
| NFR-07 Maintainability | Programme requirements stored as editable data; separate PHP modules/services |
| NFR-08 Compatibility | Responsive Bootstrap layout; verify target browsers and device sizes using the checklist |

## November 2026 enhancement traceability

| Enhancement | Requirement / design relationship | Verification |
|---|---|---|
| Student dashboard shortcuts | Supports FR-S03–FR-S06 and the original student process; does not alter profile data | Navigate dashboard links under student role |
| Programme comparison | Extends FR-S05 browsing and FR-S06 programme selection | Verify student-owned shortlist, four-item limit and stored requirement display |
| Report CSV export | Extends FR-S18–FR-S22 report viewing/history | Verify report owner restriction and snapshot contents |
| Guidance share link | Supports the documented secondary stakeholder use of explanations while keeping only student/admin accounts | Verify explicit creation, seven-day expiry, read-only scope and token isolation |
| Opportunity catalogue | Future-facing extension identified in Chapter 6; curated listings are separate from admission eligibility | Verify admin publish/archive, student filters, source and deadline |
| Audit and verification | Strengthens FR-A02–FR-A07 and NFR-01/NFR-07 catalogue maintenance | Verify actor, action and before/after values; student role denied |
| OCR drafts | Schema extension point only; not operational | Do not mark complete until OCR extraction, student confirmation and OCR-specific tests pass |
