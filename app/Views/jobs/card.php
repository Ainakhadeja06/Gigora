<?php $partTime = $job['job_type'] === 'Part-time'; ?>
<article class="card job-card <?= $partTime ? 'job-part-time' : 'job-gig' ?> h-100">
    <div class="card-body d-flex flex-column">
        <div class="job-card-top">
            <div class="company-mark" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($job['company'], 0, 1))) ?></div>
            <span class="badge job-type <?= $partTime ? 'part-time' : '' ?>"><?= esc($job['job_type']) ?></span>
        </div>
        <h3 class="job-title"><?= esc($job['title']) ?></h3>
        <p class="company-name"><?= esc($job['company']) ?></p>
        <p class="job-location"><?= esc($job['location']) ?></p>
        <div class="job-meta">
            <div><span class="meta-label">Work date</span><strong><?= esc(date('d M Y', strtotime($job['work_date']))) ?></strong></div>
            <div><span class="meta-label">Apply before / on</span><strong><?= esc(date('d M Y', strtotime($job['application_deadline']))) ?></strong></div>
        </div>
        <div class="job-card-bottom mt-auto">
            <div class="job-pay"><strong>RM <?= number_format((float) $job['pay_amount'], 2) ?></strong><span> / <?= esc($job['pay_basis']) ?></span></div>
            <a class="btn btn-primary btn-sm" href="<?= site_url('jobs/view/' . $job['id']) ?>">View job <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</article>
