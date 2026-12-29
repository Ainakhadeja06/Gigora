<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$form = session()->getFlashdata('job_form') ?? ($job ?? []);
$editing = $job !== null;
$action = $editing ? 'employer/jobs/edit/' . $job['id'] : 'employer/jobs/create';
?>
<div class="detail-card mx-auto">
    <a class="d-inline-block mb-3" href="<?= site_url('employer/jobs') ?>">← Manage jobs</a>
    <div class="card"><div class="card-body p-md-4">
        <h1 class="h3 fw-bold mb-4"><?= $editing ? 'Edit job' : 'Post a new job' ?></h1>
        <form action="<?= site_url($action) ?>" method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6"><label for="title" class="form-label">Job title</label><input type="text" id="title" name="title" class="form-control" maxlength="150" required value="<?= esc($form['title'] ?? '', 'attr') ?>"></div>
                <div class="col-md-6"><label for="company" class="form-label">Company name</label><input type="text" id="company" name="company" class="form-control" maxlength="120" required value="<?= esc($form['company'] ?? '', 'attr') ?>"></div>
                <div class="col-md-6"><label for="job_type" class="form-label">Job type</label><select name="job_type" id="job_type" class="form-select" required>
                    <?php foreach (['Gig', 'Part-time'] as $option): ?><option value="<?= esc($option, 'attr') ?>" <?= ($form['job_type'] ?? 'Gig') === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-6"><label for="location" class="form-label">Location</label><input type="text" id="location" name="location" class="form-control" maxlength="150" required value="<?= esc($form['location'] ?? '', 'attr') ?>"></div>
                <div class="col-12"><label for="description" class="form-label">Job description and requirements</label><textarea id="description" name="description" class="form-control" maxlength="5000" rows="5" required><?= esc($form['description'] ?? '') ?></textarea></div>
                <div class="col-md-6"><label for="pay_amount" class="form-label">Pay amount (RM)</label><input type="number" id="pay_amount" name="pay_amount" class="form-control" min="0.01" max="99999999.99" step="0.01" required value="<?= esc($form['pay_amount'] ?? '', 'attr') ?>"></div>
                <div class="col-md-6"><label for="pay_basis" class="form-label">Pay basis</label><select id="pay_basis" name="pay_basis" class="form-select" required>
                    <?php foreach (['hour', 'day', 'job'] as $option): ?><option value="<?= esc($option, 'attr') ?>" <?= ($form['pay_basis'] ?? 'day') === $option ? 'selected' : '' ?>>Per <?= esc($option) ?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-6"><label for="work_date" class="form-label">Work date</label><input type="date" id="work_date" name="work_date" class="form-control" <?= !$editing ? 'min="' . date('Y-m-d') . '"' : '' ?> required value="<?= esc($form['work_date'] ?? '', 'attr') ?>"></div>
                <div class="col-md-6"><label for="application_deadline" class="form-label">Application deadline</label><input type="date" id="application_deadline" name="application_deadline" class="form-control" <?= !$editing ? 'min="' . date('Y-m-d') . '"' : '' ?> required value="<?= esc($form['application_deadline'] ?? '', 'attr') ?>"><div class="form-text">On or before the work date.</div></div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Post job' ?></button>
                <a class="btn btn-outline-secondary" href="<?= site_url('employer/jobs') ?>">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
<?= $this->endSection() ?>
