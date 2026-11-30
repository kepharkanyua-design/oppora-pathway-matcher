</main>
<?php if ($isHomePage): ?>
<footer class="home-footer">
  <div class="home-shell home-footer-grid">
    <div><strong>Oppora</strong><p>A guidance and decision-support tool, not an admissions authority.</p></div>
    <nav aria-label="Explore Oppora"><strong>Explore</strong><a href="?page=about#about">About Oppora</a><a href="?page=about#how">How it works</a><a href="?page=programmes">Programmes</a><a href="?page=privacy">Privacy &amp; help</a></nav>
    <nav aria-label="Account"><strong>Account</strong><?php if (current_user()): ?><a href="?page=<?= current_user()['role'] === 'admin' ? 'admin-dashboard' : 'dashboard' ?>">Your dashboard</a><?php else: ?><a href="?page=login&amp;role=student">Student sign in</a><a href="?page=register">Create account</a><a href="?page=login&amp;role=admin">Administrator sign in</a><?php endif; ?></nav>
  </div>
  <div class="home-shell home-footer-bottom">© <?= date('Y') ?> Oppora · Make your next step a considered one.</div>
</footer>
<?php else: ?>
<footer class="app-footer">
  <div class="container app-shell d-flex flex-column flex-md-row justify-content-between gap-2">
    <span>© <?= date('Y') ?> Oppora · Make your next step a considered one.</span>
    <span class="footer-note">A guidance and decision-support tool — not an admissions authority.</span>
  </div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
