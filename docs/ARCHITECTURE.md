# Oppora system architecture

## System boundary

The only direct actors are **Student** and **Administrator**, as shown in the supplied context and use-case diagrams. Parents and career masters are secondary stakeholders who may read the explanation with the student; they do not have accounts. KUCCPS and universities are not connected as live external systems.

## Five logical processes

1. **Manage account and profile** — registration, sign-in, profile preferences, favourite programme and session access control.
2. **Capture grades** — securely receive the result-slip file, validate file type/size, validate entered grades and save one grade per subject.
3. **Maintain programmes and rules** — administrator-managed institutions, programmes and mean/subject entry requirements.
4. **Check eligibility and find alternatives** — compare the student's saved mean and subject grades with each mandatory rule; save an explained outcome; when the selected programme is not eligible, find alternatives whose full mandatory rules are met and rank them by profile fit.
5. **Produce usage summary** — count checks per programme and aggregate unmet rules for a selected period.

## Three-tier request path

```text
Student / Administrator browser
             |
             v
Presentation: PHP page controllers + HTML/CSS/Bootstrap
             |
             v
Access control: authenticated session + role checks + CSRF token
             |
             v
Application services: profile, slip validation, eligibility, recommendations, admin reports
             |
             v
Data access: PDO prepared statements + database transactions
             |
             v
MySQL: 16 relational tables       Private result-slip storage (outside web root)
```

All eligibility and recommendation processing occurs on the server. Student ownership is always obtained from the authenticated session.

## Database overview (16 tables)

| Table | Purpose |
|---|---|
| `accounts` | Unique login email, bcrypt hash and role |
| `students` | Student identity and preferred programme |
| `subjects` | Controlled subject catalogue |
| `grade_scale` | KCSE grade-to-points scale |
| `universities` | Institution details |
| `programmes` | Programme description, institution and recommendation tags |
| `profile_subjects` | Student's preferred subjects and priority |
| `profile_interests` | Stated interests |
| `profile_career_areas` | Career areas of interest |
| `profile_work_types` | Preferred type of work |
| `programme_requirements` | Mandatory mean-grade and subject-grade rules, plus source/intake metadata |
| `result_slips` | Private uploaded slip metadata and mean grade |
| `subject_grades` | Validated grade per subject on a saved slip |
| `eligibility_results` | Immutable result, explanation and JSON snapshot of rules used |
| `unmet_requirements` | Each requirement not met, with the required and obtained grade |
| `recommended_alternatives` | Eligible alternatives and their profile-fit ranking |

Foreign keys protect referential integrity. Composite/unique keys prevent duplicate student subject preferences, interests, slip subjects and recommended alternatives. Result records retain a requirements snapshot so future rule edits do not alter historical explanations.

## Eligibility rule

For each saved programme requirement, the service compares numerical grade points:

`student_grade_points >= required_grade_points`

- A `mean` rule compares the mean grade entered from the uploaded result slip.
- A `subject` rule compares the student's grade for the named subject.
- A missing required subject is not met.
- The programme is eligible only when it has at least one recorded rule and every recorded rule is met.
- A check is stored as `eligible` or `not_eligible`, with a line-by-line snapshot.

This rule is deterministic and does not derive admission cut-offs, institution capacity or placement decisions.

## Alternative ranking

Alternative candidates are evaluated against their own mandatory rules first. Only eligible candidates are scored. The score combines subject fit (55%), interests (20%), career areas (15%) and preferred type of work (10%). This operationalises the proposal's weighted matching criteria while preserving the Chapter 4 restriction that interests cannot override eligibility.

## File handling

Only PDF, JPG and PNG uploads up to 2 MB are accepted. The upload MIME type is checked server-side. Stored filenames are random and unrelated to the original filename. Files are placed in `storage/uploads` outside the `public` document root. The download endpoint checks the logged-in student's ownership before streaming the file.

## Deferred scope

The supplied Chapter 5/6 notes treat the basic opportunity listing as deferred because it has no corresponding Chapter 4 functional requirement. This release also does not include KUCCPS integration, application submission, live placement, OCR, machine learning, psychometric tests or career-master accounts.
