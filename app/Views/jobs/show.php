<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="job-detail-page">
    <a class="back-link" href="<?= site_url($owner ? 'employer/jobs' : 'jobs') ?>">← <?= $owner ? 'Manage jobs' : 'Find jobs' ?></a>
    <div class="detail-header">
        <div class="detail-heading"><div class="detail-company-mark"><?= esc(mb_strtoupper(mb_substr($job['company'], 0, 1))) ?></div><div>
            <div class="d-flex gap-2 flex-wrap mb-2"><span class="badge job-type <?= $job['job_type'] === 'Part-time' ? 'part-time' : '' ?>"><?= esc($job['job_type']) ?></span><span class="badge <?= $open ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $open ? 'Open' : 'Closed' ?></span></div>
            <h1><?= esc($job['title']) ?></h1><p><?= esc($job['company']) ?> · <?= esc($job['location']) ?></p>
        </div></div>
    </div>
    <div class="job-detail-grid">
        <article class="card description-card"><div class="card-body"><h2>About this job</h2><p class="job-description"><?= esc($job['description']) ?></p></div></article>
        <aside class="card job-summary-card"><div class="card-body">
            <p class="summary-label">Job pay</p><div class="summary-pay">RM <?= number_format((float) $job['pay_amount'], 2) ?><span> / <?= esc($job['pay_basis']) ?></span></div>
            <div class="summary-dates"><div><span>Work date</span><strong><?= esc(date('d M Y', strtotime($job['work_date']))) ?></strong></div><div><span>Application deadline</span><strong><?= esc(date('d M Y', strtotime($job['application_deadline']))) ?></strong></div></div>
            <?php if ($owner): ?>
                <a class="btn btn-primary w-100" href="<?= site_url('employer/jobs/edit/' . $job['id']) ?>">Edit job</a>
            <?php elseif ($application): ?>
                <a class="btn btn-primary w-100" href="<?= site_url('my-applications/view/' . $application['id']) ?>">View your application</a>
            <?php elseif (!$open): ?>
                <p class="text-secondary text-center mb-0">Applications are closed.</p>
            <?php elseif (!session()->get('user_id')): ?>
                <a class="btn btn-primary w-100" href="<?= site_url('login') ?>">Log in to apply</a>
            <?php elseif (session()->get('role') === 'applicant'): ?>
                <form method="post" action="<?= site_url('jobs/apply/' . $job['id']) ?>" onsubmit="return confirm('Submit your application for this job?');"><?= csrf_field() ?><button type="submit" class="btn btn-primary w-100">Apply now ↗</button></form>
                <p class="small text-secondary mt-3 mb-0">No bank details or additional verification needed to apply.</p>
            <?php endif; ?>
        </div></aside>
    </div>
</div>
<?= $this->endSection() ?>
