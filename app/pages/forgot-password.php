<?php
$pageTitle = 'Forgot password';
$isAuthPage = true;
$error = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        request_password_reset(db(), (string)($_POST['email'] ?? ''));
        $message = 'If that email belongs to an active account, a password reset link will be sent. Check your inbox and spam folder.';
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell">
  <div class="auth-layout">
    <section class="auth-story"><div><div class="page-kicker text-white-50 mb-4">Account recovery</div><h1>Get back to your Oppora account.</h1><p class="mt-3">We will send a one-time link to the email address on an active account. The link expires after one hour.</p></div></section>
    <section class="auth-form">
      <div class="page-kicker mb-2">Password help</div><h2>Reset your password</h2><p class="text-secondary small mb-4">Enter the email address you used to register.</p>
      <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
      <?php if ($message): ?><div class="alert alert-info" role="status"><?= e($message) ?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <?= csrf_field() ?>
        <div class="mb-4"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
        <button class="btn btn-primary w-100 py-3" type="submit">Send reset link</button>
      </form>
      <p class="text-secondary small mt-4 mb-0"><a class="fw-bold text-decoration-none" style="color:var(--forest)" href="?page=login&amp;role=student">Back to sign in</a></p>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
