# Oppora Web Application Presentation Script

**Estimated presentation time:** 18–22 minutes

**Audience:** project assessors, students, educators, or other stakeholders

## Preparation before presenting

- Open the application using the local or approved demonstration URL.
- Prepare a test student account and a separate administrator account. Do not display passwords or use real student records.
- Prepare a fictional KCSE result slip and grades that are appropriate for the demonstration catalogue.
- Confirm whether outbound email works before demonstrating password reset or guardian approval. Local XAMPP installations often need mail configuration.
- Explain that seeded programme thresholds are illustrative demonstration data, not official admissions requirements.
- Do not describe the application as connected to KUCCPS, an admissions authority, or a production service.

## 1. Opening and purpose

**[Show the Oppora home page.]**

Good morning/afternoon. Today I am presenting **Oppora**, a career and university pathway matching web application for Kenyan Form Four students and recent KCSE leavers.

Choosing a programme after secondary school can be difficult. Students may have their KCSE results, but still need to compare those results with programme entry rules, understand which requirements they meet, and consider other options. Programme information can also be difficult to compare when it is spread across different sources.

Oppora brings those tasks into one guided workspace. A student can browse programmes, save a preferred option, record KCSE grades, check those grades against requirements stored in the application, and read an explanation of the result. If the student does not meet the selected programme's recorded rules, Oppora can show other programmes whose mandatory rules are met and rank those alternatives using the student's stated preferences.

The central purpose is to support informed exploration. Oppora does not make an admission decision, guarantee a placement, or replace official guidance.

## 2. Scope and users

There are two direct account roles in the system: **student** and **administrator**.

Students use the application to create an account, maintain a profile, browse the catalogue, enter grades, review eligibility reports, compare programmes, and explore opportunity listings.

Administrators maintain the institution and programme catalogue, enter and update requirements and their sources, maintain opportunity listings, and review aggregate usage information. Administrator accounts are provisioned through an authorised setup process; they are not created through public student registration.

Parents or guardians may confirm an account request for a student under 18, and a student may share a report with a career master. Those people are secondary participants: they do not have Oppora accounts in this design.

**[Point out the public navigation.]**

The home, programme catalogue, programme details, and Privacy & Help pages can be explored without signing in. Saving a preferred programme and using student workspace features require a student account.

## 3. Public introduction and programme discovery

**[Scroll through the home page.]**

The home page introduces Oppora, explains how it works, and provides clear routes for new students, returning students, and administrators. It also describes the application's role as a guidance and decision-support tool.

**[Open “Programmes”. Search for a programme or choose an institution.]**

The public catalogue lets visitors search programme names, institutions, and descriptions, and filter by institution. Each card gives a short overview and shows whether entry rules have been recorded.

**[Open a programme detail page.]**

The detail page shows the institution, award, description, recorded requirements, available source information, intake year, and the date the programme record was last checked. A verification label indicates whether a date is recent, older than twelve months, or missing. This is an administrative reminder, not proof that the information is current; users should check the original source and confirm details with the institution.

A visitor can read the information publicly. A student can sign in to save the programme as a preferred option. This makes the catalogue useful before account creation while keeping personal actions within the authenticated workspace.

## 4. Registration, age acknowledgement, and sign-in

**[Open “Create account”. Do not submit a real person's details.]**

Student registration collects a name, email address, password, age-group confirmation, and acknowledgement of the current privacy information. The password must be confirmed, and the application validates the fields on the server as well as in the browser.

For a student who confirms they are 18 or older, the account can be activated after successful registration. A student who indicates they are under 18 must also provide a parent or guardian email address. That account stays inactive until the guardian reviews the request and confirms it through a time-limited email link. A guardian can also decline the request, in which case the pending registration is removed. Oppora records an age group rather than asking for a date of birth.

**[Show the student sign-in screen and point out the administrator sign-in option.]**

Student and administrator sign-ins are separate choices. The application checks that the account's role matches the selected sign-in route, so an administrator account cannot use the student sign-in option as an administrator session.

The sign-in page also provides password recovery and a link for resending a guardian confirmation request. Password reset links are single-use and expire after one hour. Guardian confirmation links expire after 48 hours. These email flows require a working mail configuration on the server; they should not be presented as operational until delivery has been tested.

## 5. Student dashboard and guided setup

**[Sign in with the prepared test student account and show the dashboard.]**

The student dashboard summarises saved result slips, eligibility checks, eligible outcomes, and progress through the three core setup actions. The next-step card changes according to what the student has completed. For example, it may suggest selecting a programme, adding a result slip, or running the first eligibility check.

The dashboard also links to the catalogue, comparison shortlist, opportunities, profile, and report history. A recent report appears here after the student has run a check.

**[Open “Getting started”.]**

The guided setup page explains three core actions:

1. Choose a programme to explore.
2. Add KCSE results.
3. Run an eligibility check.

Progress is calculated from saved data, so it remains up to date if the student returns later. Profile details such as favourite subjects, interests, career areas, and preferred work type are optional. They can help rank alternatives, but they never override mandatory entry rules.

## 6. Student profile and preferences

**[Open “My profile”.]**

The profile allows a student to update their name and preferred programme, select favourite subjects, and record interests, career areas, and preferred types of work. These preferences help Oppora understand what the student would like to explore.

This distinction is important: preferences affect the order of eligible alternatives, not eligibility itself. A programme cannot become eligible just because its tags match a student's interests.

## 7. Recording KCSE results

**[Open “Result slips”. Show the upload form and review step without using personal data.]**

The student uploads a copy of the result slip as a reference and manually enters the KCSE mean grade and subject grades. Oppora accepts PDF, JPG, or PNG files up to 2 MB. It does **not** read the grades from the document automatically; OCR is not implemented.

Before saving, the student reviews the entered grades against the original slip and confirms that they are correct. The server validates the file type and size, grade values, selected subjects, and duplicate subjects. It also checks that each subject has a grade and that the mean grade is valid.

The uploaded file is stored outside the public web folder with a random stored filename. When a student views a saved slip, the download route checks ownership against the signed-in student's account. The file is not intended to be a public link.

Each saved slip preserves a particular set of grades. A future eligibility check uses the saved version selected for that check, rather than silently changing the inputs of an earlier report.

## 8. Checking eligibility

**[Choose a saved slip and a programme, then run the prepared demonstration check.]**

The eligibility service runs on the server. It compares the student's saved grade points with the minimum grade points recorded for the selected programme.

For each mandatory rule, Oppora checks either the KCSE mean grade or the grade for a named subject. A grade at or above the minimum counts as meeting that rule. A missing required subject is treated as not met. A programme is marked eligible only if it has at least one recorded rule and every recorded mandatory rule is met.

If the programme has no requirements configured, Oppora does not invent a result; the student is asked to choose a programme whose rules have been recorded. This prevents an empty rule set from being presented as a successful eligibility check.

The check is deterministic: it applies stored rules to entered grade points. It does not calculate admission cut-offs, assess institutional capacity, submit an application, or communicate with KUCCPS.

## 9. Explained report, alternatives, and history

**[Open the new eligibility report.]**

The report names the programme and institution, shows the outcome, and explains each rule separately. For every requirement, it displays the minimum grade, the student's recorded grade, whether the rule was met, and a plain-language reason. Where available, it also shows source and intake information.

If the student does not meet the selected programme's recorded rules, Oppora looks for alternatives. It first checks every alternative against that alternative's mandatory rules. Only programmes that pass all of their recorded requirements are included.

Eligible alternatives are then ranked using profile fit: subject fit is weighted at 55%, interests at 20%, career areas at 15%, and preferred work type at 10%. The displayed score is a relative profile-fit ranking. It is **not** a probability of admission and does not change the eligibility result.

**[Open “My reports”.]**

Each eligibility check is saved as a separate report. The report stores a snapshot of the rules used at the time of the check. If an administrator later changes a requirement, the new rule applies to future checks; it does not rewrite the student's previous explanation.

From a report, the student can download a CSV or create a read-only guidance link. A guidance link exposes that report to anyone who has the link until it expires after seven days. It can contain personal academic information, so it should only be shared with a trusted person and never posted publicly. The career master does not need an Oppora account.

## 10. Comparison and opportunities

**[Open “Compare”.]**

Students can save up to four programmes and compare their institutions, award, location, verification date, recorded requirements, and available source details side by side. This helps the student review differences before deciding which programme to check. The comparison is informational; the eligibility engine still relies on the mandatory rules and the saved result slip.

**[Open “Scholarships & opportunities”.]**

Oppora also provides a curated listing for scholarships, internships, apprenticeships, and other opportunities. Listings can include a provider, description, eligibility notes, location, deadline, source, verification date, and an external application link. Expired and inactive listings are not shown to students.

These are informational listings, not funding or placement guarantees. Students should confirm the details with the provider before applying.

## 11. Privacy and help

**[Open “Privacy & Help”.]**

This page explains what information the prototype stores, how the account flows work, what an eligibility result means, and how grades are entered. It also explains report-sharing risks and answers common questions.

The page is deliberately clear that an “eligible” result is not an admission offer. It asks users to verify requirements with the institution and official placement process. The notice is project information, not an approved legal privacy policy.

Before collecting real student information in a live service, the operator would need to publish an approved privacy notice, provide a verified support contact, define retention and deletion procedures, configure and test email, and complete the required security and data-protection reviews.

## 12. Administrator workspace

**[Sign in using the prepared administrator account. Never show the password.]**

The administrator dashboard provides a date-filtered summary of checks, eligible outcomes, distinct students checked, active catalogue size, and programme usage. It also shows frequently unmet requirements and a programme verification queue.

The verification queue highlights active programme records with missing source details, missing verification dates, or dates older than twelve months. It helps administrators identify records to review; it does not independently verify sources or confirm that a requirement is current.

**[Open “Institutions”.]**

Administrators can add, edit, activate, or deactivate institutions and maintain their name, location, and website.

**[Open “Programmes”.]**

Administrators can add or update programme information, connect each programme to an institution, set its award and description, and enter the career, interest, and work-type tags used for alternative ranking. Programme records also include source and verification fields.

**[Open “Entry rules”.]**

For each programme, administrators can define a mean-grade requirement and subject-specific requirements. A rule records its minimum grade and may include a source label, source URL, and intake year. Duplicate rules for the same requirement type and subject are rejected.

Accurate maintenance is essential: Oppora can only explain the rules that administrators have entered. Before using the system for real guidance, administrators must replace illustrative data with current, verified requirements.

**[Open “Opportunities” and “Audit trail”.]**

Administrators can publish and archive opportunity listings and record sources and verification dates. Catalogue changes are recorded in an audit trail with the administrator, entity, action, and before/after details. These features support accountability and data maintenance.

## 13. How the application works

At a high level, the browser sends a request to the PHP front controller. The `page` route selects the appropriate page controller. Shared header and footer components keep navigation and presentation consistent.

The application uses PHP 8+, MySQL or MariaDB, PDO prepared statements, HTML, CSS, JavaScript, and Bootstrap 5.3. Business logic such as grade validation, eligibility evaluation, and alternative ranking runs on the server. The relational database stores accounts, student profiles, subjects, programmes, rules, slips, reports, and related records. Uploaded slip files are stored separately outside the public document root.

The request path is:

**Browser → PHP route and page → session and role checks → application service → prepared database queries and transactions → response to the browser.**

The base schema defines 16 core tables. They cover accounts and students; subject and grade references; institutions, programmes, and requirements; profile preferences; uploaded slips and subject grades; and eligibility results, unmet requirements, and alternatives. Later migrations add support for administrator audit history, comparison shortlists, opportunities, report-sharing links, password resets, and guardian consent. The OCR-draft table is preparation for possible future work; automatic result-slip reading is not implemented. Foreign keys and unique constraints help preserve relationships and prevent duplicate entries. Transactions are used for multi-step operations such as saving a slip and creating an eligibility report.

When no route is supplied, the front controller opens the public home page for a signed-out visitor, the student dashboard for a signed-in student, or the administrator dashboard for a signed-in administrator.

## 14. Security and reliability

Security controls include password hashing, session ID regeneration after sign-in, CSRF tokens on state-changing forms, role checks for protected pages, prepared SQL statements, and ownership checks for student reports and files. Sessions have an inactivity timeout, and application pages use no-store cache headers.

The account flows use expiring, single-use reset tokens and hashed guardian-consent tokens. These controls reduce risk, but they do not replace a full production security review, reliable email delivery, operational monitoring, backup and recovery testing, or an approved privacy programme.

## 15. Testing and known limits

The project includes an automated PHP smoke test and a manual checklist covering registration, validation, exact-grade boundaries, missing subjects, report snapshots, role restrictions, file ownership, administrator changes, and responsive layouts. A presenter should report only the tests actually performed on the demonstration installation; the presence of a checklist does not mean every manual test has passed.

The current release does not provide:

- Live KUCCPS or university-system integration.
- Application submission, placement confirmation, or admission guarantees.
- Automatic result-slip reading or OCR; grades are entered and checked by the student.
- Machine-learning recommendations or psychometric testing.
- Career-master accounts.
- Production-ready privacy, support, retention, email, or deployment operations.

The demonstration catalogue contains illustrative thresholds. These must not be used to advise an actual applicant. Before any real use, the catalogue must be replaced with current, verified programme data and the operational and privacy requirements must be completed.

## 16. Closing

To conclude, Oppora provides a guided way for students to explore programmes, record their KCSE results, understand how those grades compare with administrator-maintained requirements, and review eligible alternatives based on their interests and strengths.

Its most important design principle is transparency: it explains the rules it used, preserves the basis for earlier reports, and states what its results cannot tell the student. It is a decision-support prototype, not an admissions authority.

Thank you. I welcome your questions.

## Quick answers for likely questions

**Does “eligible” mean the student will be admitted?**

No. It means the entered grades meet all mandatory requirements currently recorded in Oppora for that programme. It is not an offer, placement confirmation, or guarantee.

**Does Oppora read the uploaded result slip?**

No. The student uploads it as a reference, manually enters the mean and subject grades, reviews them, and confirms they match the slip.

**Can interests make a student eligible for a programme?**

No. Mandatory requirements are checked first. Preferences only rank alternatives that already pass their own mandatory rules.

**Is the recommendation score an admission probability?**

No. It is a profile-fit ranking using subject fit, interests, career areas, and preferred work type.

**Does Oppora connect to KUCCPS?**

No. There is no live KUCCPS integration, application submission, or placement confirmation.

**Can a career master sign in?**

No. The career master is a secondary stakeholder and can read a student-shared, read-only report link without an Oppora account.

**Are the programme requirements official and always current?**

Not automatically. Administrators record sources and verification dates; they must check the original source and institution for the relevant intake. The current demo data is illustrative.

**What is needed before a live launch?**

Verified programme data, a configured and tested mail service, an approved privacy notice, verified support details, retention and deletion procedures, security and data-protection reviews, and production hosting and operational controls.
