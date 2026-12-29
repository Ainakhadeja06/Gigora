<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="hero">
    <div class="hero-copy">
        <div class="hero-eyebrow"><span class="availability-dot"></span><?= esc($totalJobs) ?> available opportunities</div>
        <h1>Work your way.<br><span>Live your way.</span></h1>
        <p>Find flexible gigs and part-time jobs that fit your schedule. Search, apply and track your progress — all in one place.</p>
        <form action="<?= site_url('jobs') ?>" method="get" class="hero-search">
            <div class="hero-search-field"><label for="heroSearch">What are you looking for?</label><input name="q" id="heroSearch" type="search" placeholder="Job title, company or location" class="form-control"></div>
            <button class="btn btn-coral" type="submit">Find jobs <span aria-hidden="true">↗</span></button>
        </form>
        <div class="hero-actions">
            <a href="<?= site_url('jobs') . '?type=Gig' ?>">Explore gigs →</a><span class="hero-separator"></span><a href="<?= site_url('jobs') . '?type=Part-time' ?>">Part-time jobs →</a>
        </div>
    </div>
    <div class="hero-spotlight">
        <div class="spotlight-header"><h2>Fresh opportunities</h2><a href="<?= site_url('jobs') ?>">Browse all ↗</a></div>
        <?php foreach (array_slice($jobs, 0, 3) as $i => $job): ?>
            <a class="spotlight-job spotlight-color-<?= $i ?>" href="<?= site_url('jobs/view/' . $job['id']) ?>">
                <div class="spotlight-icon"><?= esc(mb_strtoupper(mb_substr($job['company'], 0, 1))) ?></div>
                <div class="spotlight-info"><span><?= esc($job['job_type']) ?></span><strong><?= esc($job['title']) ?></strong><small><?= esc($job['location']) ?></small></div>
                <div class="spotlight-pay"><strong>RM <?= number_format((float) $job['pay_amount'], 2) ?></strong><small>/ <?= esc($job['pay_basis']) ?></small></div>
            </a>
        <?php endforeach; ?>
        <?php if (!$jobs): ?><div class="spotlight-empty">New gigs and part-time jobs will appear here as employers post them.</div><?php endif; ?>
        <?php if (session()->get('role') === 'employer'): ?><a class="spotlight-post" href="<?= site_url('employer/jobs/create') ?>">Post a new opportunity →</a><?php endif; ?>
    </div>
</section>
<section class="jobs-section">
    <div class="section-heading"><div><h2>Discover your next opportunity.</h2><p>Recently posted gigs and part-time jobs.</p></div><a class="btn btn-outline-primary" href="<?= site_url('jobs') ?>">View all jobs ↗</a></div>
    <div class="row g-3 g-lg-4">
        <?php foreach ($jobs as $job): ?><div class="col-sm-6 col-lg-4"><?= view('jobs/card', ['job' => $job]) ?></div><?php endforeach; ?>
        <?php if (!$jobs): ?><div class="col-12"><div class="empty-state">No available jobs yet.</div></div><?php endif; ?>
    </div>
</section>
<section class="process-panel">
    <div class="section-heading"><div><h2>From application to payday.</h2><p>Getting your next gig is simple.</p></div></div>
    <div class="row g-3">
        <div class="col-md-4"><div class="process-step process-lavender"><span class="step-symbol">01</span><h3>Discover work</h3><p>Explore flexible opportunities near you.</p></div></div>
        <div class="col-md-4"><div class="process-step process-peach"><span class="step-symbol">02</span><h3>Apply in seconds</h3><p>Send your application and track the employer's decision.</p></div></div>
        <div class="col-md-4"><div class="process-step process-mint"><span class="step-symbol">03</span><h3>Complete & submit</h3><p>Send payment details only after your work is confirmed.</p></div></div>
    </div>
</section>
<?= $this->endSection() ?>
