<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $form = session()->getFlashdata('form') ?? []; ?>
<div class="auth-shell register-shell">
    <aside class="auth-story auth-story-register">
        <div class="auth-story-content">
            <a class="auth-story-brand" href="<?= site_url('/') ?>">gigora<span>.</span></a>
            <h1>Small gigs.<br><span>Big possibilities.</span></h1>
            <p>Make time for what matters. Whether you want to earn flexibly or find the right people for your team, Gigora makes getting started simple.</p>
            <div class="auth-story-line"></div>
            <div class="auth-perks"><div><span>✓</span> Browse opportunities that suit your schedule.</div><div><span>✓</span> Apply without lengthy verification.</div><div><span>✓</span> Track your applications in one place.</div></div>
        </div>
    </aside>
    <div class="auth-form-panel">
        <div class="auth-form-inner">
            <h2>Let's get started.</h2>
            <p class="auth-subtitle">Create your Gigora account in just a few steps.</p>
            <form method="post" action="<?= site_url('register') ?>">
                <?= csrf_field() ?>
                <div class="mb-3"><label for="name" class="form-label">Full name</label><input type="text" name="name" id="name" class="form-control" required maxlength="100" autocomplete="name" placeholder="Your full name" value="<?= esc($form['name'] ?? '', 'attr') ?>"></div>
                <div class="mb-3"><label for="email" class="form-label">Email address</label><input type="email" name="email" id="email" class="form-control" required maxlength="191" autocomplete="email" placeholder="you@example.com" value="<?= esc($form['email'] ?? '', 'attr') ?>"></div>
                <fieldset class="mb-3">
                    <legend class="form-label">I want to</legend>
                    <div class="role-options">
                        <label class="role-option"><input type="radio" name="role" value="applicant" <?= ($form['role'] ?? 'applicant') === 'applicant' ? 'checked' : '' ?> required><span><strong>Find work</strong><small>Applicant account</small></span></label>
                        <label class="role-option"><input type="radio" name="role" value="employer" <?= ($form['role'] ?? '') === 'employer' ? 'checked' : '' ?> required><span><strong>Hire talent</strong><small>Employer account</small></span></label>
                    </div>
                </fieldset>
                <div class="mb-3"><label for="password" class="form-label">Password</label><input type="password" name="password" id="password" class="form-control" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="At least 8 characters"></div>
                <div class="mb-4"><label for="password_confirm" class="form-label">Confirm password</label><input type="password" name="password_confirm" id="password_confirm" class="form-control" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Re-enter your password"></div>
                <button class="btn btn-primary btn-auth w-100" type="submit">Create account <span aria-hidden="true">↗</span></button>
            </form>
            <div class="auth-switch">Already have an account? <a href="<?= site_url('login') ?>">Log in</a></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
