<?php
$viewer = current_user();
$isHomePage = true;
$pageTitle = 'About Oppora';
require __DIR__ . '/../partials/header.php';
?>
<div class="landing-home">
  <section class="home-hero" aria-labelledby="home-title">
    <div class="home-grid" aria-hidden="true"></div>
    <div class="home-shell home-hero-layout">
      <div class="home-copy">
        <span class="home-eyebrow">Career &amp; university pathway matching</span>
        <h1 id="home-title">Your results are a starting point. <span>Your future has options.</span></h1>
        <p>Understand how your KCSE results align with programme requirements, explore options that fit your strengths, and take your next step with confidence.</p>
        <div class="home-actions">
          <?php if ($viewer): ?>
            <a class="home-button home-button-primary" href="?page=<?= $viewer['role'] === 'admin' ? 'admin-dashboard' : 'dashboard' ?>">Continue to your dashboard</a>
          <?php else: ?>
            <a class="home-button home-button-primary" href="?page=register">Start your pathway</a>
          <?php endif; ?>
          <a class="home-button home-button-outline" href="#how">See how it works</a>
        </div>
      </div>
    </div>
  </section>

  <section class="home-shortcuts" aria-label="Quick links">
    <div class="home-shell home-shortcuts-grid">
      <?php if (!$viewer): ?>
        <a class="home-shortcut home-shortcut-primary" href="?page=register"><strong>New student</strong><span>Create your profile and add your KCSE results →</span></a>
        <a class="home-shortcut" href="?page=login&amp;role=student"><strong>Returning student</strong><span>Check eligibility and revisit your reports →</span></a>
        <a class="home-shortcut home-shortcut-light" href="?page=login&amp;role=admin"><strong>Administrator</strong><span>Manage programmes, requirements and opportunities →</span></a>
      <?php elseif ($viewer['role'] === 'student'): ?>
        <a class="home-shortcut home-shortcut-primary" href="?page=dashboard"><strong>Your dashboard</strong><span>Continue your pathway →</span></a>
        <a class="home-shortcut" href="?page=programmes"><strong>Explore programmes</strong><span>Review institutions and entry requirements →</span></a>
        <a class="home-shortcut home-shortcut-light" href="?page=upload"><strong>Result slips</strong><span>Review your saved academic records →</span></a>
      <?php else: ?>
        <a class="home-shortcut home-shortcut-primary" href="?page=admin-dashboard"><strong>Dashboard</strong><span>Review Oppora activity →</span></a>
        <a class="home-shortcut" href="?page=admin-programmes"><strong>Programmes</strong><span>Maintain the published catalogue →</span></a>
        <a class="home-shortcut home-shortcut-light" href="?page=admin-requirements"><strong>Entry requirements</strong><span>Keep recorded rules current →</span></a>
      <?php endif; ?>
    </div>
  </section>

  <section class="home-about" id="about">
    <div class="home-shell">
      <div class="home-about-grid">
        <div class="home-about-copy">
          <span class="home-section-kicker">Who we are</span>
          <h2>Making the next step easier to understand.</h2>
          <p>Oppora is a web-based career and university pathway matching system designed for Kenyan high school leavers. It helps students connect their KCSE academic record to the minimum entry requirements of programmes they are considering.</p>
          <p>It checks your information against published requirements and explains what the outcome means. Where a preferred option is not a match, it can point you towards alternatives informed by your stronger subjects and interests.</p>
        </div>
        <img class="home-about-image" src="assets/oppora-guidance.jpg" alt="A career adviser discussing education pathways with secondary school students">
      </div>
      <div class="home-purpose-grid">
        <article class="home-purpose-card home-purpose-dark">
          <h3>Our mission</h3>
          <p>To make post-secondary pathway decisions more informed, transparent and personalised by helping students understand how their results align with programme requirements and what options they can explore next.</p>
        </article>
        <article class="home-purpose-card home-purpose-light">
          <h3>Our vision</h3>
          <p>To support a future in which Kenyan school leavers can access clear, understandable pathway information and make confident decisions about their next stage of learning.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="home-how" id="how">
    <div class="home-shell">
      <div class="home-how-heading">
        <span class="home-section-kicker">How Oppora helps</span>
        <h2>From your results to your next possibility.</h2>
      </div>
      <div class="home-steps">
        <article class="home-step"><span>01</span><h3>Build your profile</h3><p>Share your academic information, preferred subjects and interests to create a starting point for your pathway search.</p></article>
        <article class="home-step"><span>02</span><h3>Check programme fit</h3><p>Compare your KCSE results with programme entry requirements and see an explanation of the eligibility outcome.</p></article>
        <article class="home-step"><span>03</span><h3>Explore your options</h3><p>Review alternative programmes informed by your stronger subjects and interests, then continue exploring institutions and opportunities.</p></article>
      </div>
    </div>
  </section>

  <section class="home-help" id="help">
    <div class="home-shell">
      <div><h2>Clear guidance, with honest limits.</h2><p>Oppora explains recorded entry rules. It does not promise admission, submit applications or connect live to KUCCPS.</p></div>
      <a class="home-button home-button-dark" href="?page=privacy">Privacy information &amp; FAQs</a>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
