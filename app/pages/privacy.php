<?php
$pageTitle = 'Privacy and help';
$isPublicPage = true;
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell page-wrap">
  <div class="mb-4"><div class="page-kicker">Using Oppora responsibly</div><h1 class="page-title">Privacy, safety & frequently asked questions</h1><p class="page-subtitle">A plain-language explanation of what this prototype does, how it handles student information and what its results mean.</p></div>
  <section class="surface surface-pad mb-4">
    <h2 class="section-title">Your information</h2>
    <p class="text-secondary mt-3">Oppora stores the information needed to provide its features: your account email, profile details and preferences, age-group and privacy acknowledgements, the KCSE grades you enter, uploaded result-slip files and your eligibility report history. For a pending under-18 account, the parent or guardian email is also stored.</p>
    <p class="text-secondary">At registration, students confirm whether they are 18 or older. For a student under 18, Oppora collects a parent or guardian email address and keeps the account inactive until the guardian confirms by email. Oppora does not ask for a date of birth. A guardian confirmation link expires after 48 hours; a password reset link expires after one hour and can only be used once.</p>
    <p class="text-secondary">Student pages use the signed-in account to retrieve that student's records. Uploaded result slips are kept outside the public web folder and are served through an ownership-checked download route. Do not share your password with anyone.</p>
    <p class="text-secondary mb-0">When you choose to create a guidance-sharing link, the individual report can be viewed by anyone who has that link until it expires. Share it only with someone you trust. The current prototype uses a time-limited, read-only link.</p>
  </section>
  <section class="surface surface-pad mb-4">
    <h2 class="section-title">Frequently asked questions</h2>
    <div class="faq-list mt-3">
      <details class="faq-item"><summary>Does an “eligible” result mean I have been admitted?</summary><p>No. It means that the grades you entered meet all mandatory requirements currently recorded in Oppora for that programme. It is not an admission offer, placement confirmation or guarantee of selection.</p></details>
      <details class="faq-item"><summary>Does Oppora read my result slip automatically?</summary><p>No. In this version, you upload the slip as a reference copy and manually enter the mean grade and subject grades. Check every entry against your original result slip before running an eligibility check.</p></details>
      <details class="faq-item"><summary>How are alternative programmes recommended?</summary><p>Oppora first checks each alternative against its recorded mandatory entry requirements. Only programmes that pass those rules are ranked using your selected subjects, interests, career areas and preferred type of work.</p></details>
      <details class="faq-item"><summary>Are programme requirements always current and official?</summary><p>Programme information is maintained by an administrator using recorded sources and verification dates. Requirements can change by institution and intake. Open the source shown on the programme page and confirm details with the institution and the official placement process before applying.</p></details>
      <details class="faq-item"><summary>Does Oppora connect to KUCCPS or submit applications?</summary><p>No. This prototype does not have a live KUCCPS integration and does not submit applications or make admissions decisions.</p></details>
      <details class="faq-item"><summary>What should I do if my grades or profile are incorrect?</summary><p>Open your profile or result-slip section and update your entries carefully. Run a new eligibility check after correcting grades. Previous reports remain as records of the information and rules used when those checks were made.</p></details>
      <details class="faq-item"><summary>What happens when a student under 18 registers?</summary><p>The account remains inactive until a parent or legal guardian confirms the request through an email link. If the guardian declines, the pending registration is removed. If a link expires, the student can request another guardian email from the sign-in page.</p></details>
      <details class="faq-item"><summary>How do I reset my password?</summary><p>Use “Forgot your password?” on the sign-in page. A one-time link is sent only for an active account and expires after one hour. Email delivery must be configured by the service operator.</p></details>
    </div>
  </section>
  <section class="surface surface-pad">
    <h2 class="section-title">Prototype and deployment notice</h2>
    <p class="text-secondary mt-3">This build is a project prototype. Before it is used with real student records in a live service, its operator must publish an approved privacy notice, provide a verified support contact, define data-retention and deletion procedures, configure and test email delivery, and complete the required security and data-protection reviews for the deployment context.</p>
    <p class="text-secondary mb-0">For account or data assistance with a locally installed copy, contact the administrator responsible for that installation.</p>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
