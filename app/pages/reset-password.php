<?php
$pageTitle = 'Set a new password';
$isAuthPage = true;
$token = (string)($_POST['token'] ?? $_GET['token'] ?? '');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if ((string)($_POST['password'] ?? '') !== (string)($_POST['password_confirm'] ?? '')) {
            throw new RuntimeException('Password and confirmation do not match.');
        }
        reset_account_password(db(), $token, (string)($_POST['password'] ?? ''));
        flash('success', 'Your password has been updated. Sign in with your new password.');
        go('login');
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}
$isValidToken = active_password_reset(db(), $token) !== null;
if (!$isValidToken && $error === '') $error = 'This reset link is invalid or has expired. Request a new one.';
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell">
  <div class="auth-layout">
    <section class="auth-story"><div><div class="page-kicker text-white-50 mb-4">Account security</div><h1>Choose a password only you know.</h1><p class="mt-3">Reset links are one-time use and expire one hour after they are requested.</p></div></section>
    <section class="auth-form">
      <div class="page-kicker mb-2">Password help</div><h2>Set a new password</h2>
      <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
      <?php if ($isValidToken): ?>
        <form method="post" autocomplete="new-password">
          <?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
          <div class="mb-3"><label class="form-label" for="password">New password</label><input class="form-control" type="password" id="password" name="password" minlength="8" required autocomplete="new-password"><div class="form-text">Use at least 8 characters.</div></div>
          <div class="mb-4"><label class="form-label" for="password_confirm">Confirm new password</label><input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="8" required autocomplete="new-password"></div>
          <button class="btn btn-primary w-100 py-3" type="submit">Update password</button>
        </form>
      <?php else: ?>
        <a class="btn btn-primary w-100 mt-3" href="?page=forgot-password">Request another reset link</a>
      <?php endif; ?>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
