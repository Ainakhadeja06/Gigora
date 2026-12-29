<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="dashboard-banner">
    <div><div class="dashboard-role"><?= $employer ? 'Employer dashboard' : 'Applicant dashboard' ?></div><h1>Welcome, <?= esc(session()->get('user_name')) ?>.</h1><p><?= $employer ? 'Post jobs and stay on top of incoming applications.' : 'Explore jobs and keep track of your applications.' ?></p></div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($employer): ?>
            <a class="btn btn-light fw-semibold" href="<?= site_url('employer/jobs/create') ?>">Post a job</a>
            <a class="btn btn-outline-light" href="<?= site_url('employer/jobs') ?>">Manage jobs</a>
        <?php else: ?>
            <a class="btn btn-light fw-semibold" href="<?= site_url('jobs') ?>">Find jobs</a>
            <a class="btn btn-outline-light" href="<?= site_url('my-applications') ?>">My applications</a>
        <?php endif; ?>
    </div>
</section>

<div class="row g-3 mt-2 mb-5">
    <?php foreach ($stats as $stat): ?>
        <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body"><span><?= esc($stat['label']) ?></span><strong><?= esc($stat['value']) ?></strong></div></div></div>
    <?php endforeach; ?>
</div>
<section>
    <div class="section-heading">
        <div><h2>Recent applications</h2><p><?= $employer ? 'Latest applications for your jobs.' : 'Your most recent job applications.' ?></p></div>
        <a href="<?= site_url($employer ? 'employer/applications' : 'my-applications') ?>" class="btn btn-outline-primary">View all →</a>
    </div>
    <div class="card overflow-hidden">
        <div class="table-responsive"><table class="table align-middle table-hover mb-0">
            <thead><tr><th class="ps-4">Job title</th><?php if ($employer): ?><th>Applicant</th><?php endif; ?><th>Status</th><th>Completion</th><th>Action</th></tr></thead>
            <tbody>
                <?php $colors = ['Pending' => 'text-bg-warning', 'Accepted' => 'text-bg-primary', 'Rejected' => 'text-bg-danger', 'On Hold' => 'text-bg-info']; ?>
                <?php foreach ($recent as $row): ?><tr>
                    <td class="ps-4"><strong><?= esc($row['job_title']) ?></strong><div class="small text-secondary"><?= esc($row['company']) ?></div></td>
                    <?php if ($employer): ?><td><?= esc($row['applicant_name']) ?></td><?php endif; ?>
                    <td><span class="badge <?= esc($colors[$row['status']] ?? 'text-bg-secondary', 'attr') ?>"><?= esc($row['status']) ?></span></td>
                    <td><?php if ($row['completed_at']): ?><span class="badge text-bg-success">Completed</span><?php else: ?><span class="text-secondary">Not completed</span><?php endif; ?></td>
                    <td><a class="btn btn-outline-primary btn-sm" href="<?= site_url(($employer ? 'employer/applications/view/' : 'my-applications/view/') . $row['id']) ?>"><?= $employer ? 'Review' : 'View' ?></a></td>
                </tr><?php endforeach; ?>
                <?php if (!$recent): ?><tr><td colspan="<?= $employer ? 5 : 4 ?>" class="text-center text-secondary p-4">No applications yet.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</section>
<?= $this->endSection() ?>
