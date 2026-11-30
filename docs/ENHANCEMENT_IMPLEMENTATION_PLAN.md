# Oppora enhancement implementation plan

## Governing design principles

This plan preserves the approved proposal's core: PHP + MySQL, HTML/CSS/JavaScript + Bootstrap, SSAD, Waterfall with feedback, deterministic if-else eligibility rules, validated KCSE records, explainable outcomes, alternatives ranked by stronger subjects and interests, and administrator-managed programme data.

The approved Chapter 4 system boundary has two authenticated roles: student and administrator. Parents and career masters are secondary stakeholders who use explanations shared by the student; they do not receive accounts in this version. There is no live KUCCPS integration. The enhancements below do not change these rules.

## Delivered in this update (requires the new migration)

| Enhancement | Implementation | Guardrail |
|---|---|---|
| Student dashboard | Existing overview retained; shortcuts added for comparison, opportunities and profile completion | Existing student journey and account isolation remain |
| Programme comparison | Student can shortlist up to four active programmes and compare institution, award, location, source verification date and stored requirements | Comparison does not determine eligibility; eligibility engine remains authoritative |
| Audit trail and verification | New audit table and administrator audit page; programme, institution and entry-rule create/update/archive/delete actions are logged where supported; existing programme source and verified date remain visible | Audit logs are administrator-only; historical eligibility reports retain their requirement snapshots |
| Downloadable reports | Student can export their own eligibility report as CSV | CSV is a data export; browser print-to-PDF is an interim option, not a native PDF generator |
| Scholarships and opportunities | Administrator can publish and archive curated scholarship, internship, apprenticeship and other opportunity listings; students can filter active listings and see provider, source, verification date and deadline | Listings are informational; administrators must verify provider/source and deadlines; no application is submitted by Oppora |
| Career-master guidance view | Student can create a seven-day read-only link for one eligibility report; career master opens it without an account | Preserves original two-role boundary; student initiates sharing; token is random, stored as a hash, expires, and reveals only the selected report |
| Admin analytics | Adds active opportunity count and a count of programme records with missing or older-than-12-month verification | This is catalogue hygiene information, not an admissions statistic |

## Planned, not yet implemented

### Automated result-slip extraction (OCR)

The current upload flow still requires the student to enter mean and subject grades. OCR must be an assisted extraction step, never an autonomous academic decision. Recommended implementation:

1. Accept only the existing allowed file types and size limit; malware-scan and store uploads privately.
2. Run OCR in an isolated worker using a maintained OCR engine (for example, Tesseract for supported image formats; PDF page rendering requires a separate PDF renderer).
3. Extract candidate subject names and grades into a draft, preserving page coordinates/confidence where available.
4. Show every extracted field to the student for correction and explicit confirmation.
5. Validate confirmed grades against the Oppora grade scale and subject catalogue before saving to `subject_grades`.
6. Store extraction engine/version, confidence, corrections and confirmation status for traceability; never overwrite a previously confirmed result slip.
7. If OCR fails or confidence is low, fall back to the existing manual entry flow.

The migration creates `slip_ocr_drafts` as a future extension point only. OCR processing, confidence scoring and confirmation UI are not included in this build because the project currently has no OCR dependency configured. Do not describe OCR as operational until its test cases pass.

### Further phases

- Native PDF and Excel report generation after selecting and testing a maintained library.
- CSV bulk import of programmes/requirements with validation, preview, duplicate detection and rollback.
- Mobile-first/PWA and low-data optimisation.
- Wider opportunity matching by programme, skills and location, as stated in Chapter 6.
- Formal career-master accounts only if the project scope, use-case diagram, context diagram, DFD, requirements and supervisor approval are revised. The current read-only share link is the scope-preserving alternative.
- Official data feeds and historical cut-off points only after an authorised data agreement/API is available. No live KUCCPS connection is assumed.
- Hosting, automated backups, restore drills, monitoring and load testing before any public deployment.

## Delivery sequence (Waterfall with feedback)

1. Requirements review: approve the additions and preserve the original actors, system boundary and eligibility rules.
2. Analysis/design: update use cases, context/DFD, ERD, data dictionary, wireframes and traceability matrix for the new data stores and read-only sharing flow.
3. Implementation: apply `database/migrations/002_pathway_enhancements.sql` and `database/migrations/003_account_email_flows.sql`, then deploy the PHP pages and role-protected actions.
4. Verification: run original 37 cases plus the enhancement tests below; return defects to implementation and retest.
5. Acceptance: students validate dashboard/comparison/report clarity; administrators validate change history and source verification; career masters review the shared report without receiving accounts.

## New test cases to add

- Compare: only own shortlist is visible; maximum four; inactive programmes cannot be saved; requirements shown match database.
- Report export: only report owner can export; fields and requirement explanations match the saved snapshot.
- Share link: random token works; wrong/expired/revoked token is denied; only selected report is visible; no account or editing is possible.
- Audit: institution/programme/requirement/opportunity changes record actor, action, time and before/after values; student cannot view audit page.
- Opportunities: student sees active, unexpired listings only; admin can publish/archive; malformed URLs and missing required fields are rejected.
- Verification: missing/stale programme sources are counted; no claim that old data is current.
- OCR (when implemented): clear scan, rotated scan, low-quality scan, incorrect recognition, unsupported file, oversized file, and student correction before eligibility check.
- Security: CSRF, IDOR, XSS, SQL injection, private file access, token expiry and role isolation.

## Acceptance gates

- Mandatory entry rules remain the sole basis of Eligible/Not eligible.
- Interests, career areas and work types only influence alternative ranking/suitability; they never override mandatory rules.
- Every report is immutable and retains its requirements snapshot.
- No demo thresholds are presented as official requirements.
- Student data is private by default; report sharing is explicit and temporary.
- New pages remain responsive and meet the existing proposed five-second eligibility response target under measured test conditions.
