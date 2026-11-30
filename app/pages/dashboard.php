<?php
$user = require_role('student');
$pdo = db(); $sid = (int)$user['student_id'];
$pageTitle = 'Student overview';
$stats = [];
$q = $pdo->prepare('SELECT COUNT(*) FROM result_slips WHERE student_id=?'); $q->execute([$sid]); $stats['slips']=(int)$q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM eligibility_results WHERE student_id=?'); $q->execute([$sid]); $stats['checks']=(int)$q->fetchColumn();
$q = $pdo->prepare("SELECT COUNT(*) FROM eligibility_results WHERE student_id=? AND status='eligible'"); $q->execute([$sid]); $stats['eligible']=(int)$q->fetchColumn();
$profile = $pdo->prepare('SELECT s.*, p.title AS preferred_title, u.name AS institution FROM students s LEFT JOIN programmes p ON p.programme_id=s.preferred_programme_id LEFT JOIN universities u ON u.university_id=p.university_id WHERE s.student_id=?');
$profile->execute([$sid]); $student=$profile->fetch();
$recent = $pdo->prepare('SELECT er.result_id, er.status, er.checked_on, p.title, u.name AS institution FROM eligibility_results er JOIN programmes p ON p.programme_id=er.programme_id JOIN universities u ON u.university_id=p.university_id WHERE er.student_id=? ORDER BY er.checked_on DESC LIMIT 1');
$recent->execute([$sid]); $latest=$recent->fetch();
$journeyComplete = ($student['preferred_title'] ? 1 : 0) + ($stats['slips'] > 0 ? 1 : 0) + ($stats['checks'] > 0 ? 1 : 0);
$profileProgress = (int)round(($journeyComplete / 3) * 100);
if (!$student['preferred_title']) {
  $nextActionTitle = 'Choose a programme to explore'; $nextActionText = 'Start with a course or programme that interests you.'; $nextActionUrl = '?page=programmes'; $nextActionButton = 'Browse programmes';
} elseif ($stats['slips'] === 0) {
  $nextActionTitle = 'Add your KCSE result slip'; $nextActionText = 'Upload a copy and enter your mean grade and subject grades.'; $nextActionUrl = '?page=upload'; $nextActionButton = 'Add result slip';
} elseif ($stats['checks'] === 0) {
  $nextActionTitle = 'Run your first eligibility check'; $nextActionText = 'Compare your saved grades with the programme requirements.'; $nextActionUrl = '?page=upload'; $nextActionButton = 'Check eligibility';
} else {
  $nextActionTitle = 'Explore what else is possible'; $nextActionText = 'Compare programmes, review your reports or update your preferences.'; $nextActionUrl = '?page=compare'; $nextActionButton = 'Compare programmes';
}
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell page-wrap">
  <div class="hero-panel mb-4">
    <div class="page-kicker text-white-50">Student workspace</div>
    <h1 class="mt-2">A clearer path begins with a better picture of your options.</h1>
    <p class="mt-3 mb-4">Welcome, <?= e($user['full_name']) ?>. Explore programmes, add your KCSE results and understand how your academic profile aligns with the requirements.</p>
    <div class="d-flex flex-wrap gap-2"><a class="btn btn-light" href="?page=upload">Upload result slip <span class="ms-1">→</span></a><a class="btn btn-outline-light" href="?page=programmes">Explore programmes</a></div>
    <div class="hero-art"></div>
  </div>
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-label">Saved result slips</div><div class="stat-value"><?= $stats['slips'] ?></div><div class="stat-note">Your academic records</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-label">Eligibility checks</div><div class="stat-value"><?= $stats['checks'] ?></div><div class="stat-note">Reports in your history</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-label">Eligible outcomes</div><div class="stat-value"><?= $stats['eligible'] ?></div><div class="stat-note">Based on recorded rules</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-label">Journey progress</div><div class="stat-value"><?= $profileProgress ?>%</div><div class="progress mt-2"><div class="progress-bar" style="width:<?= $profileProgress ?>%"></div></div><div class="stat-note mt-2"><a href="?page=onboarding" class="text-decoration-none"><?= $journeyComplete ?>/3 core steps complete</a></div></div></div>
  </div>
  <div class="surface surface-pad mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div><div class="page-kicker">Your next step</div><h2 class="section-title mt-1 mb-1"><?= e($nextActionTitle) ?></h2><p class="muted-small mb-0"><?= e($nextActionText) ?></p></div>
    <div class="d-flex flex-wrap gap-2"><a class="btn btn-primary" href="<?= e($nextActionUrl) ?>"><?= e($nextActionButton) ?> →</a><a class="btn btn-outline-primary" href="?page=onboarding">View setup guide</a></div>
  </div>
  <div class="row g-3 mb-4"><div class="col-md-4"><a class="surface surface-pad d-block text-decoration-none h-100" href="?page=compare"><strong>Compare programmes</strong><div class="muted-small mt-1">Shortlist and review up to four options.</div></a></div><div class="col-md-4"><a class="surface surface-pad d-block text-decoration-none h-100" href="?page=opportunities"><strong>Scholarships & opportunities</strong><div class="muted-small mt-1">Explore verified listings and deadlines.</div></a></div><div class="col-md-4"><a class="surface surface-pad d-block text-decoration-none h-100" href="?page=profile"><strong>Improve your profile</strong><div class="muted-small mt-1">Keep interests and career preferences current.</div></a></div></div>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="surface surface-pad h-100">
        <div class="d-flex justify-content-between align-items-start"><div><div class="page-kicker">Your latest report</div><h2 class="section-title mt-1">A recent eligibility check</h2></div><a href="?page=history" class="small fw-bold text-decoration-none" style="color:var(--forest)">View all</a></div>
        <?php if ($latest): ?>
          <div class="d-flex align-items-center justify-content-between gap-3 mt-4 mb-3"><div><div class="fw-bold"><?= e($latest['title']) ?></div><div class="muted-small mt-1"><?= e($latest['institution']) ?> · <?= e(format_date($latest['checked_on'])) ?></div></div><span class="badge-soft <?= $latest['status']==='eligible'?'badge-success':'badge-warning' ?>"><?= $latest['status']==='eligible'?'Eligible':'Not eligible' ?></span></div>
          <a href="?page=result&id=<?= (int)$latest['result_id'] ?>" class="btn btn-soft">Open explained report →</a>
        <?php else: ?>
          <div class="empty-state"><div class="empty-icon">↗</div><div class="fw-bold text-dark">Your first report is one step away</div><p class="small mb-3">Upload your result slip and choose a programme to see an explained eligibility outcome.</p><a href="?page=upload" class="btn btn-primary">Get started</a></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="surface surface-pad h-100">
        <div class="page-kicker">Your starting point</div><h2 class="section-title mt-1">Favourite programme</h2>
        <?php if ($student['preferred_title']): ?><div class="mt-4 fw-bold"><?= e($student['preferred_title']) ?></div><div class="muted-small mt-1"><?= e($student['institution']) ?></div><?php else: ?><p class="text-secondary small mt-3">You have not selected a preferred programme yet. Browse options and save one to your profile.</p><?php endif; ?>
        <div class="mt-4 d-flex flex-wrap gap-2"><a href="?page=profile" class="btn btn-soft">Edit profile</a><a href="?page=programmes" class="btn btn-outline-primary">Browse catalog</a></div>
      </div>
    </div>
  </div>
  <div class="source-note mt-4"><strong>A note about decisions:</strong> Oppora compares your saved grades with programme requirements entered by the administrator. It does not submit applications, confirm placement or replace official KUCCPS and institution guidance.</div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
