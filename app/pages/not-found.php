<?php
$pageTitle = 'Page not found';
require __DIR__ . '/../partials/header.php';
?>
<div class="container app-shell page-wrap"><div class="surface empty-state"><div class="empty-icon">?</div><h1 class="page-title">Page not found</h1><p class="text-secondary">The page may have moved or the link may be incorrect.</p><a href="?page=<?=current_user()?(current_user()['role']==='admin'?'admin-dashboard':'dashboard'):'login'?>" class="btn btn-primary">Go to Oppora</a></div></div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
