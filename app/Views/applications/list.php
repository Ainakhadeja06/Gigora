<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$listPath = $employer ? 'employer/applications' : 'my-applications';
$detailsPath = $employer ? 'employer/applications/view/' : 'my-applications/view/';
$badge = ['Pending' => 'text-bg-warning', 'Accepted' => 'text-bg-primary', 'Rejected' => 'text-bg-danger', 'On Hold' => 'text-bg-info'];
?>
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1"><?= esc($title) ?></h1>
        <p class="text-secondary mb-0"><?= $employer ? 'Review applicants and manage selection statuses.' : 'Track your submitted job applications.' ?></p>
    </div>
    <?php if ($employer): ?>
        <a class="btn btn-primary" href="<?= esc(site_url('employer/applications/export') . '?' . http_build_query(['q' => $keyword, 'status' => $status]), 'attr') ?>">Export PDF</a>
    <?php else: ?>
        <a class="btn btn-primary" href="<?= site_url('jobs') ?>">Find jobs</a>
    <?php endif; ?>
</div>

<div class="card card-body mb-3">
    <form action="<?= site_url($listPath) ?>" method="get" class="row g-3 align-items-end">
        <div class="col-md-7">
            <label for="q" class="form-label">Search applications</label>
            <input type="search" name="q" id="q" class="form-control" value="<?= esc($keyword, 'attr') ?>" placeholder="<?= $employer ? 'Job title, company or applicant name' : 'Job title or company' ?>">
        </div>
        <div class="col-md-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="">All statuses</option>
                <?php foreach ($statuses as $option): ?>
                    <option value="<?= esc($option, 'attr') ?>" <?= $status === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button type="submit" class="btn btn-primary">Search</button></div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Job</th>
                    <?php if ($employer): ?><th>Applicant</th><?php endif; ?>
                    <th>Applied on</th>
                    <th>Application status</th>
                    <th>Completion</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($applications as $row): ?>
                <tr>
                    <td class="ps-3"><div class="fw-semibold"><?= esc($row['job_title']) ?></div><div class="small text-secondary"><?= esc($row['company']) ?></div></td>
                    <?php if ($employer): ?><td><?= esc($row['applicant_name']) ?></td><?php endif; ?>
                    <td><?= esc(substr($row['created_at'], 0, 10)) ?></td>
                    <td><span class="badge <?= esc($badge[$row['status']] ?? 'text-bg-secondary', 'attr') ?>"><?= esc($row['status']) ?></span></td>
                    <td><?= $row['completed_at'] ? '<span class="badge text-bg-success">Completed</span>' : '<span class="text-secondary">Not completed</span>' ?></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?= site_url($detailsPath . $row['id']) ?>"><?= $employer ? 'Review' : 'View' ?></a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$applications): ?>
                <tr><td colspan="<?= $employer ? 6 : 5 ?>" class="text-center text-secondary py-5">No applications found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
