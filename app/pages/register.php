<?php
if (current_user()) go(current_user()['role']==='admin'?'admin-dashboard':'dashboard');
$pageTitle = 'Create account';
$isAuthPage = true;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $password = (string)($_POST['password'] ?? '');
        if ($password !== (string)($_POST['password_confirm'] ?? '')) throw new RuntimeException('Password and confirmation do not match.');
        $ageGroup = (string)($_POST['age_group'] ?? '');
        register_student(
            db(),
            (string)($_POST['full_name'] ?? ''),
            (string)($_POST['email'] ?? ''),
            $password,
            $ageGroup,
            (string)($_POST['privacy_acknowledged'] ?? '') === '1',
            (string)($_POST['guardian_email'] ?? '')
        );
        if ($ageGroup === 'minor') {
            flash('info', 'Your account is pending. A parent or guardian must confirm using the email link before you can sign in.');
        } else {
            flash('success', 'Your account has been created. Sign in to complete your profile.');
        }
        go('login');
    } catch (Throwable $ex) { $error = $ex->getMessage(); }
}
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell">
  <div class="auth-layout">
    <section class="auth-story">
      <div><div class="page-kicker text-white-50 mb-4">Start with what you know</div><h1>Your grades are one part of your story. Let's connect the rest.</h1><p class="mt-3">Create a private student profile, explore programmes and get an explained view of how your results line up with entry requirements.</p></div>
      <div><div class="auth-perk"><span class="perk-dot"></span> Save your profile and favourite programmes</div><div class="auth-perk"><span class="perk-dot"></span> Keep a history of your eligibility checks</div></div>
    </section>
    <section class="auth-form">
      <div class="page-kicker mb-2">Student registration</div><h2>Create your account</h2><p class="text-secondary small mb-4">A few details to get you started.</p>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" required maxlength="140" value="<?= e($_POST['full_name'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" required maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></div>
        <fieldset class="mb-3">
          <legend class="form-label">Age confirmation</legend>
          <div class="form-check"><input class="form-check-input" type="radio" id="age_adult" name="age_group" value="adult" required <?= (($_POST['age_group'] ?? '') === 'adult') ? 'checked' : '' ?>><label class="form-check-label" for="age_adult">I am 18 or older</label></div>
          <div class="form-check"><input class="form-check-input" type="radio" id="age_minor" name="age_group" value="minor" required <?= (($_POST['age_group'] ?? '') === 'minor') ? 'checked' : '' ?>><label class="form-check-label" for="age_minor">I am under 18</label></div>
          <div class="mt-2"><label class="form-label" for="guardian_email">Parent or guardian email <span class="text-secondary">(required if under 18)</span></label><input class="form-control" type="email" id="guardian_email" name="guardian_email" maxlength="190" autocomplete="email" value="<?= e($_POST['guardian_email'] ?? '') ?>"><div class="form-text">For a student under 18, the account stays locked until a parent or guardian confirms by email.</div></div>
        </fieldset>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="privacy_acknowledged" name="privacy_acknowledged" value="1" required <?= (($_POST['privacy_acknowledged'] ?? '') === '1') ? 'checked' : '' ?>><label class="form-check-label small" for="privacy_acknowledged">I have read the <a href="?page=privacy" target="_blank" rel="noopener">current privacy information</a> and understand this is a project prototype, not an approved legal privacy notice.</label></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" minlength="8" required><div class="form-text">Use at least 8 characters.</div></div>
        <div class="mb-4"><label class="form-label" for="password_confirm">Confirm password</label><input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="8" required></div>
        <button class="btn btn-primary w-100 py-3" type="submit">Create account <span class="ms-2">→</span></button>
      </form>
      <p class="text-secondary small mt-4 mb-0">Already registered? <a class="fw-bold text-decoration-none" style="color:var(--forest)" href="?page=login">Sign in</a></p>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
