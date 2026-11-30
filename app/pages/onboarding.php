<?php
$user = require_role('student');
$pdo = db();
$sid = (int)$user['student_id'];
$pageTitle = 'Your Oppora journey';

$q = $pdo->prepare('SELECT preferred_programme_id FROM students WHERE student_id=?');
$q->execute([$sid]);
$preferredProgrammeId = (int)$q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM result_slips WHERE student_id=?');
$q->execute([$sid]);
$slipCount = (int)$q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM eligibility_results WHERE student_id=?');
$q->execute([$sid]);
$checkCount = (int)$q->fetchColumn();
$q = $pdo->prepare('SELECT (SELECT COUNT(*) FROM profile_subjects WHERE student_id=?)+(SELECT COUNT(*) FROM profile_interests WHERE student_id=?)+(SELECT COUNT(*) FROM profile_career_areas WHERE student_id=?)+(SELECT COUNT(*) FROM profile_work_types WHERE student_id=?)');
$q->execute([$sid, $sid, $sid, $sid]);
$preferenceCount = (int)$q->fetchColumn();

$steps = [
    ['title'=>'Choose a programme', 'description'=>'Set a programme you would like to explore. You can change it at any time.', 'done'=>$preferredProgrammeId > 0, 'href'=>'?page=programmes', 'action'=>'Browse programmes'],
    ['title'=>'Add your KCSE results', 'description'=>'Upload a copy of your result slip and enter the mean grade and subject grades exactly as shown.', 'done'=>$slipCount > 0, 'href'=>'?page=upload', 'action'=>$slipCount ? 'View result slips' : 'Add result slip'],
    ['title'=>'Run an eligibility check', 'description'=>'Select your saved result slip and compare it with the recorded entry requirements.', 'done'=>$checkCount > 0, 'href'=>'?page=upload', 'action'=>'Check eligibility'],
];
$completed = count(array_filter($steps, fn($step) => $step['done']));
$progress = (int)round(($completed / count($steps)) * 100);
$next = null;
foreach ($steps as $step) { if (!$step['done']) { $next = $step; break; } }
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell page-wrap">
  <div class="mb-4"><div class="page-kicker">A step-by-step guide</div><h1 class="page-title">Your Oppora journey</h1><p class="page-subtitle">Work through these steps at your own pace. Your preferences help sort alternatives, while eligibility always depends on the recorded mandatory entry requirements.</p></div>
  <div class="surface surface-pad mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center"><div><div class="page-kicker">Your progress</div><h2 class="section-title mt-1 mb-1"><?= $completed ?> of <?= count($steps) ?> core steps complete</h2><p class="muted-small mb-0">You can return here whenever you need a reminder of what to do next.</p></div><div class="text-md-end"><div class="fw-bold fs-3" style="color:var(--forest)"><?= $progress ?>%</div><div class="muted-small">Journey progress</div></div></div>
    <div class="progress mt-3" role="progressbar" aria-label="Journey progress" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:<?= $progress ?>%"></div></div>
  </div>
  <div class="row g-3">
    <?php foreach ($steps as $i => $step): ?>
      <div class="col-12"><section class="surface surface-pad d-flex flex-column flex-md-row gap-3 align-items-md-center">
        <div class="step-marker <?= $step['done'] ? 'step-marker-done' : '' ?>"><?= $step['done'] ? '✓' : (string)($i + 1) ?></div>
        <div class="flex-grow-1"><div class="d-flex align-items-center flex-wrap gap-2"><h2 class="section-title mb-0"><?= e($step['title']) ?></h2><span class="badge-soft <?= $step['done'] ? 'badge-success' : 'badge-neutral' ?>"><?= $step['done'] ? 'Completed' : 'To do' ?></span></div><p class="muted-small mb-0 mt-2"><?= e($step['description']) ?></p></div>
        <a class="btn <?= $step['done'] ? 'btn-soft' : 'btn-primary' ?> flex-shrink-0" href="<?= e($step['href']) ?>"><?= e($step['action']) ?> →</a>
      </section></div>
    <?php endforeach; ?>
  </div>
  <div class="surface surface-pad mt-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center"><div><div class="page-kicker">Optional profile detail</div><h2 class="section-title mt-1">Add your strengths and interests</h2><p class="muted-small mb-0">Tell Oppora which subjects you enjoy and what career areas interest you. These details can help rank eligible alternatives; they do not make an otherwise ineligible programme eligible.</p><p class="muted-small mt-2 mb-0">Saved preference entries: <strong><?= $preferenceCount ?></strong></p></div><a class="btn btn-outline-primary flex-shrink-0" href="?page=profile">Update my profile →</a></div>
  </div>
  <?php if ($next): ?><div class="source-note mt-4"><strong>Your next step:</strong> <?= e($next['title']) ?>. <a href="<?= e($next['href']) ?>">Continue here</a>.</div><?php else: ?><div class="source-note mt-4"><strong>You have completed the core setup.</strong> You can now compare programmes, review your reports and revisit your profile whenever your interests change.</div><?php endif; ?>
  <div class="muted-small mt-3">Oppora is a guidance tool. It does not submit applications, confirm placement or replace official institution and KUCCPS information.</div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
