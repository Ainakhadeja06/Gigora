<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="browse-header mb-4">
    <div class="mb-4"><h1>Your next opportunity awaits.</h1><p>Search flexible jobs by title, company, location or type.</p></div>
    <form action="<?= site_url('jobs') ?>" method="get" class="row g-3 align-items-end">
        <div class="col-md-7">
            <label for="q" class="form-label">Search jobs</label>
            <input type="search" name="q" id="q" class="form-control" placeholder="Job title, company or location" value="<?= esc($keyword, 'attr') ?>">
        </div>
        <div class="col-md-3">
            <label for="type" class="form-label">Job type</label>
            <select name="type" id="type" class="form-select">
                <option value="">All types</option>
                <?php foreach (['Gig', 'Part-time'] as $option): ?><option value="<?= esc($option, 'attr') ?>" <?= $type === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary" type="submit">Search</button></div>
    </form>
</section>
<div class="section-heading mb-3">
    <div><h2>Available jobs</h2><p><?= count($jobs) ?> matching job<?= count($jobs) === 1 ? '' : 's' ?></p></div>
    <?php if ($keyword !== '' || $type !== ''): ?><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('jobs') ?>">Clear filters</a><?php endif; ?>
</div>
<div class="row g-3 g-lg-4">
    <?php foreach ($jobs as $job): ?><div class="col-sm-6 col-lg-4"><?= view('jobs/card', ['job' => $job]) ?></div><?php endforeach; ?>
    <?php if (!$jobs): ?><div class="col-12"><div class="empty-state">No jobs match your search. Try a different keyword or job type.</div></div><?php endif; ?>
</div>
<?= $this->endSection() ?>
