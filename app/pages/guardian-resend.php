<?php
$pageTitle = 'Resend guardian email';
$isAuthPage = true;
$error = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        resend_guardian_consent(db(), (string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''));
        $message = 'If the credentials match a pending under-18 registration, a new confirmation email will be sent to its saved guardian address.';
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell">
  <div class="auth-layout">
    <section class="auth-story"><div><div class="page-kicker text-white-50 mb-4">Parent or guardian confirmation</div><h1>Need another confirmation email?</h1><p class="mt-3">The student can request another message if the first guardian link expired or was missed.</p></div></section>
    <section class="auth-form">
      <div class="page-kicker mb-2">Pending account</div><h2>Resend guardian email</h2><p class="text-secondary small mb-4">Enter the student's account email and password. A new link can be requested once every 15 minutes.</p>
      <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
      <?php if ($message): ?><div class="alert alert-info" role="status"><?= e($message) ?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="email">Student email address</label><input class="form-control" type="email" id="email" name="email" required maxlength="190" autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="mb-4"><label class="form-label" for="password">Student password</label><input class="form-control" type="password" id="password" name="password" required autocomplete="current-password"></div>
        <button class="btn btn-primary w-100 py-3" type="submit">Request new guardian email</button>
      </form>
      <p class="text-secondary small mt-4 mb-0"><a class="fw-bold text-decoration-none" style="color:var(--forest)" href="?page=login&amp;role=student">Back to sign in</a></p>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
