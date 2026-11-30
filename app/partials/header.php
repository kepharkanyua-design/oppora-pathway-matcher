<?php
$pageTitle = $pageTitle ?? 'Your pathway starts here';
$user = current_user();
$activePage = $_GET['page'] ?? '';
$isHomePage = $isHomePage ?? false;
$isPublicPage = $isPublicPage ?? false;
$isAuthPage = $isAuthPage ?? false;
$usePublicTheme = $isHomePage || $isPublicPage;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="<?= $usePublicTheme || $isAuthPage ? '#061233' : '#103b35' ?>">
  <title><?= e($pageTitle) ?> · Oppora</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <?php if ($usePublicTheme || $isAuthPage): ?><link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet"><?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/app.css" rel="stylesheet">
  <?php if ($isAuthPage): ?><link href="assets/auth.css" rel="stylesheet"><?php endif; ?>
  <?php if ($usePublicTheme): ?><link href="assets/home.css" rel="stylesheet"><?php endif; ?>
</head>
<body class="<?= $isHomePage ? 'home-page' : '' ?><?= $isPublicPage ? ' public-page' : '' ?><?= $isAuthPage ? ' auth-page' : '' ?>">
<?php if ($isHomePage): ?>
  <div class="home-topline"><div class="home-shell"><span>A clearer path after Form Four</span><span>A guidance tool, not an admissions authority</span></div></div>
<?php endif; ?>
<header class="topbar">
  <div class="container-fluid app-shell d-flex align-items-center justify-content-between gap-3 <?= $user ? '' : 'guest-header' ?>">
    <a class="brand" href="?page=<?= $user ? ($user['role']==='admin'?'admin-dashboard':'dashboard') : 'about' ?>">
      <span class="brand-mark" aria-hidden="true">O</span><span>oppora<span class="brand-dot">.</span></span>
    </a>
    <?php if ($user): ?>
      <button class="mobile-nav-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation"><span></span><span></span><span></span></button>
      <nav id="mainNav" class="collapse navbar-collapse topnav d-lg-flex justify-content-end">
        <div class="nav-links">
          <a class="<?= $activePage==='about'?'active':'' ?>" href="?page=about#about">About Oppora</a>
          <a href="?page=about#how">How it works</a>
          <a class="<?= $activePage==='privacy'?'active':'' ?>" href="?page=privacy">Privacy &amp; help</a>
          <?php if ($user['role'] === 'student'): ?>
            <a class="<?= $activePage==='dashboard'?'active':'' ?>" href="?page=dashboard">Overview</a>
            <a class="<?= $activePage==='onboarding'?'active':'' ?>" href="?page=onboarding">Getting started</a>
            <a class="<?= $activePage==='profile'?'active':'' ?>" href="?page=profile">My profile</a>
            <a class="<?= in_array($activePage,['programmes','programme'],true)?'active':'' ?>" href="?page=programmes">Programmes</a>
            <a class="<?= $activePage==='upload'?'active':'' ?>" href="?page=upload">Result slips</a>
            <a class="<?= $activePage==='history'?'active':'' ?>" href="?page=history">My reports</a>
            <a class="<?= $activePage==='compare'?'active':'' ?>" href="?page=compare">Compare</a>
            <a class="<?= $activePage==='opportunities'?'active':'' ?>" href="?page=opportunities">Opportunities</a>
          <?php else: ?>
            <a class="<?= $activePage==='admin-dashboard'?'active':'' ?>" href="?page=admin-dashboard">Dashboard</a>
            <a class="<?= $activePage==='admin-institutions'?'active':'' ?>" href="?page=admin-institutions">Institutions</a>
            <a class="<?= $activePage==='admin-programmes'?'active':'' ?>" href="?page=admin-programmes">Programmes</a>
            <a class="<?= $activePage==='admin-requirements'?'active':'' ?>" href="?page=admin-requirements">Entry rules</a>
            <a class="<?= $activePage==='admin-opportunities'?'active':'' ?>" href="?page=admin-opportunities">Opportunities</a>
            <a class="<?= $activePage==='admin-audit'?'active':'' ?>" href="?page=admin-audit">Audit log</a>
          <?php endif; ?>
        </div>
        <div class="user-menu">
          <span class="user-avatar"><?= e(mb_strtoupper(mb_substr((string)($user['full_name'] ?? $user['email']),0,1))) ?></span>
          <span class="user-name"><?= e($user['full_name'] ?: $user['email']) ?></span>
          <form class="logout-form" method="post" action="?page=logout"><?= csrf_field() ?><button class="logout-link" type="submit">Sign out</button></form>
        </div>
      </nav>
    <?php else: ?>
      <div class="guest-nav d-flex gap-2 align-items-center">
        <a class="nav-login" href="?page=about#about">About Oppora</a>
        <a class="nav-login" href="?page=about#how">How it works</a>
        <a class="nav-login" href="?page=programmes">Programmes</a>
        <a class="nav-login" href="?page=privacy">Privacy &amp; help</a>
        <a class="nav-login" href="?page=login&amp;role=student">Sign in</a>
        <a class="btn btn-primary btn-sm px-3" href="?page=register">Create account</a>
      </div>
    <?php endif; ?>
  </div>
</header>
<main class="app-main">
  <?php foreach (take_flash() as $message): ?>
    <div class="container app-shell pt-3"><div class="alert alert-<?= e($message['type']) ?> alert-dismissible fade show" role="alert"><?= e($message['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>
  <?php endforeach; ?>
