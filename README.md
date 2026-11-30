# Oppora — Career and University Pathway Matching System

A responsive PHP/MySQL web application for Kenyan Form Four students and recent KCSE leavers. It implements the student and administrator functions in the supplied Oppora Chapters 2, 4, 5 and 6, the use-case/DFD/ERD material, and the eligibility logic diagram.

## Technology choice

The implementation retains the stack already selected in the project documents:

- PHP 8+ (procedural, modular PHP; PDO for database access)
- MySQL 8+ or a recent MariaDB version
- HTML, CSS, JavaScript and Bootstrap 5.3
- Apache/XAMPP for local development

No PHP framework, machine-learning service, KUCCPS connection or external admissions API is required. Password recovery and guardian approval use the hosting server's configured PHP mail transport.

## What is implemented

### Public landing page and account access

- Public About Oppora page with a project overview, catchphrase, mission and vision, and a short explanation of the pathway-matching process.
- Separate student and administrator sign-in choices. The login handler verifies that the account role matches the selected sign-in path.
- Registration includes a required acknowledgement of the current prototype privacy information and an age-group confirmation. Accounts for students under 18 remain inactive until a guardian confirms by email; declined requests are removed.
- One-time password reset links expire after one hour. Guardian approval links expire after 48 hours and can be reissued by the student.
- Administrator accounts are provisioned through the authorised setup process.


### Student workspace

- Student registration and sign-in; passwords are stored as bcrypt hashes.
- Profile creation/editing: favourite subjects, interests, career areas, preferred type of work and preferred programme.
- Browse institutions and programmes, review recorded entry requirements and save a preferred programme.
- Upload a PDF, JPG or PNG result slip (maximum 2 MB) and manually enter the mean grade and subject grades.
- Server-side file, grade and duplicate-subject validation.
- Rule-based eligibility checks against mean-grade and subject-grade requirements.
- Explained reports that show every rule, the required grade, the student's grade, and any unmet requirement.
- Alternative programmes that the student meets, ranked by profile fit; previous reports remain available.
- Private, ownership-checked access to uploaded result slip files.

### Administrator workspace

- Pre-provisioned administrator account (created through a CLI script).
- Add/update/activate institutions and programmes.
- Maintain the mean-grade and subject-specific entry rules without changing PHP code.
- Record source labels, source URLs and intake years for rules.
- View programme usage counts and the most frequently failed requirements for a selected date range.

### Security and reliability controls

- Server-side role checks on every protected route.
- Student record ownership is derived from the authenticated session, not a URL-supplied student ID.
- PDO prepared statements, CSRF tokens, bcrypt password hashing and session ID regeneration.
- Expiring, single-use password reset tokens; guardian consent tokens are stored as hashes and limited to one request every 15 minutes.
- 30-minute inactivity timeout by default (configurable).
- Uploads stored outside the public web root and downloaded only through an ownership-checked route.
- Database transactions for profile updates, slip saving and eligibility report creation.
- Historical eligibility reports store a snapshot of the requirements used at check time. New rule changes therefore affect new checks and do not rewrite old reports.


## Phase 1 release (November 2026)

Phase 1 strengthens the first-use experience and the trust information around Oppora without changing the mandatory eligibility rules, recommendation ordering logic, original student/admin roles or stored result history.

### Student experience

- A guided `Getting started` page tracks three core actions from the student's saved data: choose a preferred programme, save a KCSE result slip, and complete an eligibility check.
- The student dashboard shows progress through those actions and suggests the next unfinished step.
- Subject strengths, interests, career areas and preferred work types remain optional profile information. They can influence the ranking of eligible alternatives but cannot override mandatory programme requirements.

### Data transparency and administration

- Programme pages label whether an administrator verification date is recorded, is older than 12 months, or is missing, and surface the available source details.
- The administrator dashboard includes a verification queue for active programme records with missing source information or a missing/old verification date.
- New eligibility reports preserve rule-level source label, source URL and intake year in the immutable requirement snapshot. Older reports remain readable; source fields that were not captured at the time are shown as unavailable rather than backfilled into the historical record.

### Privacy and account safeguards

- A public Privacy & Help page explains the data held by the prototype, report-sharing risks, manual KCSE grade entry, eligibility limitations and FAQs. It is a project notice, not a substitute for an approved legal privacy policy.
- Sign-out now uses a CSRF-protected POST request. The CSRF token is rotated after successful sign-in, password hashes use PHP's current `PASSWORD_DEFAULT` setting and are upgraded on successful login when needed, and application pages send no-store cache headers.
- Existing session protections remain in place: strict cookie-only sessions, HttpOnly/SameSite cookies, session ID regeneration, role checks, ownership checks and inactivity timeout.

### Phase 1 verification checklist

1. Register and sign in as a student. Confirm the first dashboard action points to programme selection.
2. Select a programme and confirm the checklist updates; upload a slip and enter grades; confirm the report step updates after an eligibility check.
3. Open a programme page and review the verification badge, programme source and per-rule source/intake information.
4. Sign in as an administrator and review the programme verification queue. Editing a programme should let the administrator add its source and verification date.
5. Open Privacy & Help, use the sign-out button, and confirm a direct GET request to the logout route is rejected.
6. Run `php tests/smoke.php` and lint PHP files. Complete the manual browser/database checks on the target XAMPP installation before relying on the prototype.

### Known Phase 1 limits

- The verification queue checks for missing source details and verification dates older than 365 days; it does not independently validate a source or prove that a programme is current.
- Email delivery must be configured and tested on the hosting server before password resets or guardian approval can be used. PHP `mail()` may not be configured on a local Windows XAMPP install.
- A production privacy/legal review, approved support contact, data-retention/deletion procedure and centrally shared login-rate limit are not included.
- Students still enter and confirm KCSE grades manually; OCR, bulk catalogue import, native PDF/Excel reports, and live KUCCPS integration remain out of scope.
- The prototype's administrator must replace demonstration thresholds and verify every live programme requirement for the relevant intake before actual student use.

## Installation on Windows with XAMPP

**Quick setup:** extract this project into the `htdocs` folder of your XAMPP installation (for example, `C:\xampp\htdocs\OPPORA`), start MySQL in XAMPP, then double-click `setup_windows.bat`. The helper detects XAMPP beside the project, imports the schema and demo records, creates a dedicated `oppora_app` MySQL account (rather than using root for the web application), writes its credentials to the ignored local file `app/config.local.php`, creates an administrator account using a password prompt, checks required PHP extensions, and runs the PHP smoke tests. It will warn before resetting an existing `oppora` database. You still need to start Apache in XAMPP when prompted.

1. Install XAMPP with Apache, PHP 8+, MySQL/MariaDB and the PHP extensions `pdo_mysql`, `fileinfo` and `mbstring` enabled.
2. Copy the `OPPORA` folder into the `htdocs` directory inside that XAMPP installation. The setup helper uses the matching XAMPP installation even if it is not at `C:\xampp`.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `database/schema.sql`, `database/demo_seed.sql`, and then migrations `database/migrations/002_pathway_enhancements.sql` and `database/migrations/003_account_email_flows.sql` into the `oppora` database. The schema script creates the database.
6. Open a terminal in `C:\xampp\htdocs\oppora_project` and create the first administrator:

   ```powershell
   php scripts/create_admin.php admin@oppora.local 'ReplaceThisWithAUnique12CharPassword!'
   ```

   Use a private password of at least 12 characters. The password is not stored in the project files.
7. Confirm that `storage/uploads` is writable by the Apache/PHP account. It is outside `public`, so uploaded files are not directly web-accessible.
8. Open `http://localhost/OPPORA/public/` (use the actual folder name if you named it differently).
9. Register a student account, sign in, complete the profile, upload a result slip, enter its grades, choose a programme and run an eligibility check.
10. Sign in separately with the administrator credentials to maintain the catalogue and rules.

The Bootstrap and font assets are loaded from their CDNs, so the browser needs internet access for those vendor styles/scripts. Oppora uses its own database (`oppora`) and connection settings, independent from other applications in the same XAMPP instance; its local defaults are host `127.0.0.1` and port `3306`. The Windows setup helper creates a dedicated `oppora_app` account and stores its local credentials in the git-ignored `app/config.local.php`; manual installations can use environment variables or the documented root defaults. For another environment, set `OPPORA_DB_HOST`, `OPPORA_DB_PORT`, `OPPORA_DB_NAME`, `OPPORA_DB_USER`, `OPPORA_DB_PASS`, `OPPORA_ENV` and optionally `OPPORA_SESSION_TIMEOUT` as environment variables. Change the XAMPP root MySQL password for any shared or hosted installation.

For account emails, set `OPPORA_APP_URL` to the canonical public URL of the application (for example `https://example.org/oppora/public`) and `OPPORA_MAIL_FROM` to a verified sender address. Configure the host's PHP mail transport and test it before enabling live registration. Do not put mail credentials in source control. The local XAMPP setup does not configure outbound email automatically.

## Demonstration data warning

`database/demo_seed.sql` contains fictional/illustrative entry thresholds to support project demonstration and boundary testing. It is explicitly labelled **DEMO DATA — not official admission guidance**. Do not use these rules to advise an actual applicant. Before a real deployment, the administrator must replace them with the current published requirements, record the source and intake year, and verify all programme data with the relevant institution and official placement sources.

The application does not connect to KUCCPS and cannot confirm placement, cut-off points, capacity, admissions or the current validity of an institution's rules.

## Result-slip handling

The documents require upload and validation of result slips and grades, but do not specify optical character recognition. This build therefore stores the original slip and asks the student to key in the mean grade and subject grades. The system validates the entered values and compares them with saved rules; it does not claim to read the slip image or PDF automatically. Students should check their entries against the uploaded copy before running a check.

## Alternative matching method

Only programmes whose recorded mandatory rules are all met can appear as alternatives. Those eligible alternatives are ranked with a transparent weighted score:

- Subject fit: 55% (preferred-subject overlap and the student's grades in required subjects)
- Interests: 20%
- Career areas: 15%
- Preferred type of work: 10%

The score is a profile-fit ranking, not a probability of admission or a new eligibility rule. If the student does not meet an alternative's mandatory requirements, interests do not make that programme eligible.


### Sharing a live XAMPP demo publicly

XAMPP's `localhost` address is private to the computer running Apache. For a temporary public demonstration, use the isolated Apache port and Cloudflare Tunnel instructions in [`docs/PUBLIC_DEMO_XAMPP.md`](docs/PUBLIC_DEMO_XAMPP.md). Do not expose XAMPP's normal port 80, phpMyAdmin, or the full `htdocs` directory to the internet. A stable short address such as `https://oppora.co.ke` requires a registered domain and a configured production host or named tunnel; a free Quick Tunnel creates a temporary random `trycloudflare.com` address.

## Project structure

```text
oppora_project/
├── app/
│   ├── pages/                 Student, administrator, onboarding and privacy pages
│   ├── partials/              Shared navigation and layout
│   ├── services/eligibility.php
│   ├── auth.php               Registration and sign-in
│   ├── bootstrap.php          Session, headers and application setup
│   ├── config.php             Database and session settings
│   ├── database.php           PDO connection
│   └── helpers.php            CSRF, access control and common functions
├── database/
│   ├── schema.sql             16-table MySQL schema
│   └── demo_seed.sql          Clearly marked illustrative sample data
├── docs/
│   ├── ARCHITECTURE.md
│   ├── REQUIREMENT_TRACEABILITY.md
│   └── TEST_CHECKLIST.md
├── public/
│   ├── assets/                Responsive CSS and small JavaScript helpers
│   └── index.php              Front controller
├── scripts/create_admin.php  CLI-only initial administrator provisioning
└── storage/uploads/           Private result-slip file storage
```

## Known limits and future work

- No live KUCCPS or university system integration.
- No admissions application submission, placement confirmation, recruitment, mentorship management or psychometric testing.
- No machine-learning recommender.
- No career-master account; career masters and parents are secondary stakeholders who can review an explained report with the student.
- A basic curated scholarship/opportunity listing and administrator maintenance page are included as an extension. Listings must be checked with the provider; they are not placement or funding guarantees.
- Sample institution/programme records and thresholds must be verified and replaced before use for real decisions.
- The project documents describe a local prototype; production hosting, privacy impact assessment, operational backups, monitoring, load testing and deployment are not completed here.

## Backups

For a local demo, export the `oppora` database regularly in phpMyAdmin (Export → SQL) and keep a dated copy outside the XAMPP folder. For automated backups on a hosted setup, schedule `mysqldump` through the host's task scheduler and test a restore. Do not store database exports in `public/`.

## Validation performed on this build

- PHP source files were checked with `php -l` in the build environment.
- The project SQL and page flows were reviewed against the supplied requirements and diagrams.
- A live MySQL integration run could not be executed in the build environment because it does not have the PHP `pdo_mysql` driver or a running MySQL/MariaDB server. Complete the database and browser test checklist on the target XAMPP installation before presenting it as fully tested.

## Pathway enhancements (November 2026)

The updated package adds a student programme comparison shortlist, a CSV eligibility-report export, a student-initiated seven-day read-only career-guidance share link, curated scholarship/opportunity listings, administrator opportunity maintenance, catalogue audit history, and additional programme verification analytics.

For a fresh installation, `setup_windows.bat` imports both `database/migrations/002_pathway_enhancements.sql` and `database/migrations/003_account_email_flows.sql` after the base schema and demonstration data. For an existing database, back it up first, then import each migration once through phpMyAdmin. Do not rerun the base `schema.sql` against a database containing records: it drops and recreates the original tables.

The original two authenticated roles are retained. Career masters remain secondary stakeholders without accounts; the student can share one time-limited read-only report for a guidance discussion. Oppora still does not connect live to KUCCPS.

Automated result-slip OCR is documented as a planned assisted workflow, not a completed feature. Students must continue entering and confirming grades manually until an OCR engine, confirmation UI and test cases are implemented. Native PDF/Excel export and bulk import are also future work; CSV export is available now.

See `docs/ENHANCEMENT_IMPLEMENTATION_PLAN.md` for scope controls, delivery phases and test cases.
