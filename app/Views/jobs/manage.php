<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h1 class="page-title mb-1">Manage jobs</h1><p class="text-secondary mb-0">Create, view and manage your job listings.</p></div>
    <a class="btn btn-primary" href="<?= site_url('employer/jobs/create') ?>">+ Post a job</a>
</div>
<div class="card card-body mb-3">
    <form action="<?= site_url('employer/jobs') ?>" method="get" class="row g-3 align-items-end">
        <div class="col-md-7"><label for="q" class="form-label">Search your jobs</label><input type="search" class="form-control" name="q" id="q" value="<?= esc($keyword, 'attr') ?>" placeholder="Job title, company or location"></div>
        <div class="col-md-3"><label for="type" class="form-label">Job type</label><select class="form-select" name="type" id="type">
            <option value="">All types</option>
            <?php foreach (['Gig', 'Part-time'] as $option): ?><option value="<?= esc($option, 'attr') ?>" <?= $type === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach; ?>
        </select></div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary" type="submit">Search</button></div>
    </form>
</div>
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle table-hover mb-0">
            <thead><tr><th class="ps-3">Job title</th><th>Type</th><th>Location</th><th>Work date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($jobs as $job): ?>
                <tr>
                    <td class="ps-3 fw-semibold"><?= esc($job['title']) ?></td>
                    <td><?= esc($job['job_type']) ?></td>
                    <td><?= esc($job['location']) ?></td>
                    <td><?= esc($job['work_date']) ?></td>
                    <td><div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('jobs/view/' . $job['id']) ?>">View</a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('employer/jobs/edit/' . $job['id']) ?>">Edit</a>
                        <form method="post" action="<?= site_url('employer/jobs/delete/' . $job['id']) ?>" onsubmit="return confirm('Delete this job permanently?');">
                            <?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$jobs): ?><tr><td colspan="5" class="text-secondary text-center py-5">No job listings found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
