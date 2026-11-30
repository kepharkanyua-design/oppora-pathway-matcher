<?php
if (current_user()) go(current_user()['role']==='admin'?'admin-dashboard':'dashboard');
$role = (string)($_POST['role'] ?? $_GET['role'] ?? 'student');
if (!in_array($role, ['student', 'admin'], true)) $role = 'student';
$isAdminLogin = $role === 'admin';
$isAuthPage = true;
$pageTitle = $isAdminLogin ? 'Administrator sign in' : 'Student sign in';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ((int)($_SESSION['login_locked_until'] ?? 0) > time()) {
        $error = 'Too many unsuccessful attempts. Please wait a few minutes before trying again.';
    } else {
        try {
            login_account(db(), (string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''), $role);
            flash('success', 'Welcome back. You are signed in.');
            go(current_user()['role']==='admin'?'admin-dashboard':'dashboard');
        } catch (Throwable $ex) { $error = $ex->getMessage(); }
    }
}
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell">
  <div class="auth-layout">
    <section class="auth-story">
      <div><div class="page-kicker text-white-50 mb-4"><?= $isAdminLogin ? 'Administrator workspace' : 'Your next chapter' ?></div><h1><?= $isAdminLogin ? 'Keep pathway information clear, current and dependable.' : 'Turn your results into a clearer direction.' ?></h1><p class="mt-3"><?= $isAdminLogin ? 'Manage programme information, entry requirements and opportunities that help students make informed choices.' : 'Bring your KCSE grades, interests and ambitions together. Understand your options before you make your next move.' ?></p></div>
      <div>
        <?php if ($isAdminLogin): ?>
          <div class="auth-perk"><span class="perk-dot"></span> Maintain institutions and programme requirements</div><div class="auth-perk"><span class="perk-dot"></span> Publish opportunity information</div><div class="auth-perk"><span class="perk-dot"></span> Review administrative activity</div>
        <?php else: ?>
          <div class="auth-perk"><span class="perk-dot"></span> Clear explanations for every eligibility result</div><div class="auth-perk"><span class="perk-dot"></span> Alternative programmes that fit your strengths</div><div class="auth-perk"><span class="perk-dot"></span> Your reports saved in one place</div>
        <?php endif; ?>
      </div>
    </section>
    <section class="auth-form">
      <div class="page-kicker mb-2"><?= $isAdminLogin ? 'Administrator access' : 'Student access' ?></div><h2><?= $isAdminLogin ? 'Administrator sign in' : 'Student sign in' ?></h2><p class="text-secondary small mb-4">Use the email address and password connected to your <?= $isAdminLogin ? 'administrator' : 'student' ?> account.</p>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <?= csrf_field() ?>
        <input type="hidden" name="role" value="<?= e($role) ?>">
        <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" required autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="mb-4"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" required autocomplete="current-password"></div>
        <button class="btn btn-primary w-100 py-3" type="submit">Sign in <span class="ms-2">→</span></button>
      </form>
      <p class="text-secondary small mt-3 mb-0"><a class="fw-bold text-decoration-none" style="color:var(--forest)" href="?page=forgot-password">Forgot your password?</a></p>
      <p class="text-secondary small mt-2 mb-0">Waiting for guardian confirmation? <a class="fw-bold text-decoration-none" style="color:var(--forest)" href="?page=guardian-resend">Request another email</a></p>
      <?php if (!$isAdminLogin): ?>
        <p class="text-secondary small mt-4 mb-0">New to Oppora? <a class="fw-bold text-decoration-none" style="color:var(--forest)" href="?page=register">Create your student account</a></p>
      <?php else: ?>
        <p class="text-secondary small mt-4 mb-0">Need an administrator account? Contact the system owner. Admin accounts are not created through public registration.</p>
      <?php endif; ?>
      <p class="text-secondary small mt-3 mb-0"><a class="fw-bold text-decoration-none" style="color:var(--forest)" href="?page=about#access">← Back to role selection</a></p>
    </section>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
