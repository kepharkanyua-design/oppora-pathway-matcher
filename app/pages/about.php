<?php
$viewer = current_user();
$pageTitle = 'About Oppora';
require __DIR__ . '/../partials/header.php';
?>
<div class="about-page">
  <section class="about-hero">
    <div class="container app-shell about-hero-grid">
      <div class="about-hero-copy">
        <div class="page-kicker text-white-50 mb-3">A clearer path after Form Four</div>
        <p class="about-eyebrow">OPPORA · CAREER &amp; UNIVERSITY PATHWAY MATCHING</p>
        <h1>Your results are a starting point. <span>Your future has options.</span></h1>
        <p class="about-hero-lede">Understand how your KCSE results align with programme requirements, explore options that fit your strengths, and take your next step with confidence.</p>
        <div class="about-hero-actions">
          <a class="btn btn-light" href="#access">Choose your sign-in <span aria-hidden="true">→</span></a>
          <a class="about-text-link" href="#about">Discover Oppora <span aria-hidden="true">↓</span></a>
        </div>
        <div class="about-trust-line"><span class="trust-dot"></span> Clear information. Explained outcomes. Better-informed choices.</div>
      </div>
      <div class="about-hero-art" aria-label="Illustration of a student progressing along an academic pathway" role="img">
        <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
        <div class="art-sun"></div>
        <div class="art-path"><span class="path-node node-one"></span><span class="path-node node-two"></span><span class="path-node node-three"></span></div>
        <div class="art-book book-back"></div><div class="art-book book-front"><span></span><span></span></div>
        <div class="art-cap"><i></i><b></b></div>
        <div class="art-card art-card-top"><span class="art-card-icon">✓</span><span><strong>Eligibility</strong><small>Understand the requirements</small></span></div>
        <div class="art-card art-card-bottom"><span class="art-card-icon">↗</span><span><strong>More possibilities</strong><small>Explore alternative pathways</small></span></div>
        <div class="art-spark spark-one">✦</div><div class="art-spark spark-two">✧</div>
      </div>
    </div>
    <div class="about-hero-wave" aria-hidden="true"></div>
  </section>

  <section class="container app-shell about-intro" id="about">
    <div class="about-section-heading">
      <div class="page-kicker">Who we are</div>
      <h2>Making the next step easier to understand.</h2>
    </div>
    <div class="about-intro-copy">
      <p><strong>Oppora</strong> is a web-based career and university pathway matching system designed for Kenyan high school leavers. It helps students connect their KCSE academic record to the minimum entry requirements of programmes they are considering.</p>
      <p>Instead of leaving students to interpret programme requirements on their own, Oppora validates the information they provide, checks it against published requirements and explains what the outcome means. Where a preferred option is not a match, it can point students towards alternatives informed by their stronger subjects and interests.</p>
      <p class="about-note"><span>Our approach</span> Oppora is designed to complement students, parents and career guidance professionals. It supports informed decisions; it does not replace professional counselling or make admission decisions.</p>
    </div>
  </section>

  <section class="about-purpose-section">
    <div class="container app-shell">
      <div class="row g-4">
        <div class="col-md-6">
          <article class="purpose-card mission-card h-100">
            <div class="purpose-icon" aria-hidden="true">◎</div>
            <div class="page-kicker">Our mission</div>
            <h2>Turn academic information into meaningful direction.</h2>
            <p>To make post-secondary pathway decisions more informed, transparent and personalised by helping students understand how their results align with programme requirements and what options they can explore next.</p>
          </article>
        </div>
        <div class="col-md-6">
          <article class="purpose-card vision-card h-100">
            <div class="purpose-icon" aria-hidden="true">✧</div>
            <div class="page-kicker">Our vision</div>
            <h2>A future where every learner can see a way forward.</h2>
            <p>To support a future in which Kenyan school leavers can access clear, understandable pathway information and make confident decisions about their next stage of learning.</p>
          </article>
        </div>
      </div>
      <p class="purpose-disclaimer">Mission and vision statements are Oppora’s proposed expression of the project’s objectives and intended contribution.</p>
    </div>
  </section>

  <section class="container app-shell about-how">
    <div class="text-center about-centered-heading">
      <div class="page-kicker">How Oppora helps</div>
      <h2>From your results to your next possibility.</h2>
      <p>A straightforward process that keeps the reasoning visible at every step.</p>
    </div>
    <div class="row g-3 g-lg-4 mt-2">
      <div class="col-md-4"><article class="how-card h-100"><span class="how-number">01</span><div class="how-icon">▤</div><h3>Build your profile</h3><p>Share your academic information, preferred subjects and interests to create a starting point for your pathway search.</p></article></div>
      <div class="col-md-4"><article class="how-card h-100"><span class="how-number">02</span><div class="how-icon">⌕</div><h3>Check programme fit</h3><p>Compare your KCSE results with programme entry requirements and see an explanation of the eligibility outcome.</p></article></div>
      <div class="col-md-4"><article class="how-card h-100"><span class="how-number">03</span><div class="how-icon">↗</div><h3>Explore your options</h3><p>Review alternative programmes informed by your stronger subjects and interests, then continue exploring institutions and opportunities.</p></article></div>
    </div>
    <div class="about-disclaimer"><span aria-hidden="true">ⓘ</span><p>Oppora provides guidance and decision support using programme information gathered from public sources. It is not an admissions authority, and it does not submit applications or connect live to KUCCPS.</p></div>
  </section>

  <section class="container app-shell about-how pb-5">
    <div class="text-center about-centered-heading">
      <div class="page-kicker">Before you begin</div>
      <h2>Clear guidance, with honest limits.</h2>
      <p>Oppora explains recorded entry rules. It does not promise admission or replace official guidance.</p>
      <a class="btn btn-outline-primary" href="?page=privacy">Read privacy information &amp; FAQs →</a>
    </div>
  </section>

  <section class="about-access" id="access">
    <div class="container app-shell">
      <div class="text-center about-centered-heading access-heading">
        <div class="page-kicker text-white-50">Welcome to Oppora</div>
        <h2>Choose how you would like to sign in.</h2>
        <p>Choose the workspace that matches your role to continue.</p>
      </div>
      <?php if (!$viewer): ?>
        <div class="row justify-content-center g-3 g-lg-4 access-cards">
          <div class="col-md-5 col-lg-4">
            <article class="access-card h-100">
              <div class="access-card-top"><span class="access-symbol student-symbol" aria-hidden="true">↗</span><span class="access-label">For learners</span></div>
              <h3>Student</h3>
              <p>Build your profile, add your KCSE results, check programme eligibility and explore pathways that fit your strengths.</p>
              <a class="btn btn-primary w-100" href="?page=login&amp;role=student">Sign in as a student <span aria-hidden="true">→</span></a>
              <div class="access-footnote">New to Oppora? <a href="?page=register">Create a student account</a>.</div>
            </article>
          </div>
          <div class="col-md-5 col-lg-4">
            <article class="access-card h-100">
              <div class="access-card-top"><span class="access-symbol admin-symbol" aria-hidden="true">⚙</span><span class="access-label">For system managers</span></div>
              <h3>Administrator</h3>
              <p>Manage institutions, programmes and entry requirements, maintain opportunity listings and review system activity.</p>
              <a class="btn btn-outline-primary w-100" href="?page=login&amp;role=admin">Sign in as an administrator <span aria-hidden="true">→</span></a>
              <div class="access-footnote">Administrator accounts are created through the authorised setup process.</div>
            </article>
          </div>
        </div>
        <p class="access-security">Your account role determines the tools and information you can access.</p>
      <?php else: ?>
        <div class="access-signed-in">
          <p>You are signed in as <?= e($viewer['role'] === 'admin' ? 'an administrator' : 'a student') ?>.</p>
          <a class="btn btn-light" href="?page=<?= $viewer['role'] === 'admin' ? 'admin-dashboard' : 'dashboard' ?>">Continue to your dashboard <span aria-hidden="true">→</span></a>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
