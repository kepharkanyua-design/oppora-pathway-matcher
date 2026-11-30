<?php
$pageTitle = 'Parent or guardian confirmation';
$isAuthPage = true;
$token = (string)($_POST['token'] ?? $_GET['token'] ?? '');
$error = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if ((string)($_POST['decision'] ?? '') === 'decline') {
            decline_guardian_consent(db(), $token);
            $message = 'The pending registration has been declined and removed.';
        } elseif ((string)($_POST['guardian_confirmation'] ?? '') === '1') {
            confirm_guardian_consent(db(), $token);
            $message = 'Thank you. The student can now sign in to Oppora.';
        } else {
            throw new RuntimeException('Confirm that you are the parent or guardian and consent to this account before continuing.');
        }
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}
$consent = $message === '' ? active_guardian_consent(db(), $token) : null;
if (!$consent && $message === '' && $error === '') $error = 'This confirmation link is invalid or has expired.';
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell">
  <div class="auth-layout">
    <section class="auth-story"><div><div class="page-kicker text-white-50 mb-4">Parent or guardian confirmation</div><h1>A student needs your approval to create an account.</h1><p class="mt-3">Please review Oppora's privacy and help information before making a decision.</p></div></section>
    <section class="auth-form">
      <div class="page-kicker mb-2">Student account request</div><h2>Review this request</h2>
      <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
      <?php if ($message): ?><div class="alert alert-info" role="status"><?= e($message) ?></div><?php endif; ?>
      <?php if ($consent): ?>
        <p class="text-secondary">The student name on the request is <strong><?= e($consent['full_name']) ?></strong>. The account will remain locked unless a parent or guardian confirms.</p>
        <p><a href="?page=privacy" target="_blank" rel="noopener">Read Privacy, safety &amp; FAQs</a></p>
        <form method="post">
          <?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
          <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="guardian_confirmation" value="1" id="guardian_confirmation"><label class="form-check-label" for="guardian_confirmation">I am this student's parent or legal guardian, and I consent to the student creating an Oppora account.</label></div>
          <div class="d-flex flex-wrap gap-2"><button class="btn btn-primary" type="submit" name="decision" value="confirm">Confirm and activate account</button><button class="btn btn-outline-secondary" type="submit" name="decision" value="decline" formnovalidate>Decline and remove request</button></div>
        </form>
      <?php endif; ?>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
