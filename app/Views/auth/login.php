<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $form = session()->getFlashdata('form') ?? []; ?>
<div class="auth-shell">
    <aside class="auth-story">
        <div class="auth-story-content">
            <a class="auth-story-brand" href="<?= site_url('/') ?>">gigora<span>.</span></a>
            <h1>Your next chapter <span>starts here.</span></h1>
            <p>Log in to discover new opportunities, manage your applications and move one step closer to your goals.</p>
            <div class="auth-story-line"></div>
            <div class="auth-story-note">Work that fits your life.<br>Opportunities that fit your ambitions.</div>
        </div>
    </aside>
    <div class="auth-form-panel">
        <div class="auth-form-inner">
            <h2>Welcome back.</h2>
            <p class="auth-subtitle">Enter your details to access your Gigora account.</p>
            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label for="email" class="form-label">Email address</label><input type="email" name="email" id="email" class="form-control" required maxlength="191" autocomplete="email" placeholder="you@example.com" value="<?= esc($form['email'] ?? '', 'attr') ?>"></div>
                <div class="mb-4"><label for="password" class="form-label">Password</label><input type="password" name="password" id="password" class="form-control" required maxlength="72" autocomplete="current-password" placeholder="Enter your password"></div>
                <button class="btn btn-primary btn-auth w-100" type="submit">Log in <span aria-hidden="true">↗</span></button>
            </form>
            <div class="auth-switch">New to Gigora? <a href="<?= site_url('register') ?>">Create an account</a></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
