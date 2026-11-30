<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$page = (string)($_GET['page'] ?? (current_user() ? ((current_user()['role'] === 'admin') ? 'admin-dashboard' : 'dashboard') : 'about'));
$routes = [
    'about'=>'about.php', 'home'=>'about.php', 'privacy'=>'privacy.php', 'login'=>'login.php', 'register'=>'register.php', 'logout'=>'logout.php',
    'forgot-password'=>'forgot-password.php', 'reset-password'=>'reset-password.php', 'guardian-consent'=>'guardian-consent.php', 'guardian-resend'=>'guardian-resend.php',
    'dashboard'=>'dashboard.php', 'profile'=>'profile.php', 'onboarding'=>'onboarding.php', 'privacy'=>'privacy.php', 'programmes'=>'programmes.php',
    'programme'=>'programme.php', 'upload'=>'upload.php', 'check'=>'check.php',
    'result'=>'result.php', 'history'=>'history.php', 'download'=>'download.php',
    'compare'=>'compare.php', 'opportunities'=>'opportunities.php', 'admin-opportunities'=>'admin-opportunities.php',
    'admin-audit'=>'admin-audit.php', 'share-report'=>'share-report.php', 'guidance'=>'guidance.php', 'export-report'=>'export-report.php',
    'admin-dashboard'=>'admin-dashboard.php', 'admin-institutions'=>'admin-institutions.php',
    'admin-programmes'=>'admin-programmes.php', 'admin-requirements'=>'admin-requirements.php',
];
if (!isset($routes[$page])) not_found();
require __DIR__ . '/../app/pages/' . $routes[$page];
