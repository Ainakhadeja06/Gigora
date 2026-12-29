<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Gigora') ?> | Gigora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= esc(base_url('css/style.css'), 'attr') ?>?v=7" rel="stylesheet">
</head>
<body>
<?php $uri = preg_replace('#^index\.php/?#', '', trim(uri_string(), '/')); ?>
<nav class="navbar navbar-expand-lg site-navbar" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>" aria-label="Gigora home"><span class="logo-mark">g</span><span>gigora<span class="logo-dot">.</span></span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav me-auto gap-lg-1">
                <a class="nav-link <?= $uri === '' || $uri === 'index.php' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Home</a>
                <a class="nav-link <?= str_starts_with($uri, 'jobs') ? 'active' : '' ?>" href="<?= site_url('jobs') ?>">Find jobs</a>
                <?php if (session()->get('user_id')): ?>
                    <a class="nav-link <?= $uri === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">Dashboard</a>
                    <?php if (session()->get('role') === 'employer'): ?>
                        <a class="nav-link <?= str_starts_with($uri, 'employer/jobs') ? 'active' : '' ?>" href="<?= site_url('employer/jobs') ?>">Manage jobs</a>
                        <a class="nav-link <?= str_starts_with($uri, 'employer/applications') ? 'active' : '' ?>" href="<?= site_url('employer/applications') ?>">Applications</a>
                    <?php else: ?>
                        <a class="nav-link <?= str_starts_with($uri, 'my-applications') ? 'active' : '' ?>" href="<?= site_url('my-applications') ?>">My applications</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 py-3 py-lg-0">
                <?php if (session()->get('user_id')): ?>
                    <span class="user-chip"><span class="user-avatar"><?= esc(mb_strtoupper(mb_substr(session()->get('user_name'), 0, 1))) ?></span><span><strong><?= esc(session()->get('user_name')) ?></strong><small><?= esc(ucfirst(session()->get('role'))) ?></small></span></span>
                    <form id="logoutForm" method="post" action="<?= site_url('logout') ?>"><?= csrf_field() ?><button class="btn btn-outline-secondary btn-sm" type="submit">Log out</button></form>
                <?php else: ?>
                    <a class="btn btn-plain" href="<?= site_url('login') ?>">Log in</a>
                    <a class="btn btn-primary" href="<?= site_url('register') ?>">Get started <span aria-hidden="true">↗</span></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container main-content py-4 py-lg-5">
    <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success" role="status"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?><div class="alert alert-danger" role="alert"><strong>Please check the following:</strong><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>
<footer class="site-footer mt-auto">
    <div class="container py-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div><a class="footer-brand" href="<?= site_url('/') ?>">gigora<span>.</span></a><p class="small mb-0">Gig and part-time job marketplace · IMS566 group project</p></div>
        <div class="d-flex flex-wrap gap-3 small"><a href="<?= site_url('jobs') ?>">Find jobs</a><?php if (!session()->get('user_id')): ?><a href="<?= site_url('register') ?>">Create account</a><?php endif; ?></div>
    </div>
</footer>
<?php if (session()->get('user_id')): ?>
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmTitle" aria-describedby="logoutConfirmText" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-body p-4 p-md-5 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:#ECE1EF;color:#79506D;font-size:30px;font-weight:750;" aria-hidden="true">↗</div>
                <h2 class="h4 fw-bold mb-3" id="logoutConfirmTitle">Log out of Gigora?</h2>
                <p class="text-secondary mb-4" id="logoutConfirmText">Are you sure you want to log out of your account? You can log in again anytime to continue.</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary flex-fill" id="confirmLogoutButton">Log out</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (session()->get('user_id')): ?>
<script>
(function () {
    var form = document.getElementById('logoutForm');
    var element = document.getElementById('logoutConfirmModal');
    var confirmButton = document.getElementById('confirmLogoutButton');
    if (!form || !element || !confirmButton) return;

    // Bootstrap modal when available; native confirmation as an offline fallback.
    var modal = window.bootstrap && window.bootstrap.Modal ? new window.bootstrap.Modal(element) : null;
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (modal) {
            modal.show();
        } else if (window.confirm('Are you sure you want to log out of your account?')) {
            form.submit();
        }
    });

    confirmButton.addEventListener('click', function () {
        confirmButton.disabled = true;
        form.submit();
    });
})();
</script>
<?php endif; ?>
</body>
</html>
