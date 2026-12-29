<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="detail-card mx-auto">
    <a class="d-inline-block mb-3" href="<?= site_url('my-applications/view/' . $application['id']) ?>">← Back to application</a>
    <div class="card">
        <div class="card-body p-md-4">
            <span class="badge text-bg-success mb-2">Job completed</span>
            <h1 class="h3 fw-bold">Submit payment details</h1>
            <p class="text-secondary"><?= esc($application['job_title']) ?> · <?= esc($application['company']) ?></p>
            <div class="alert alert-warning small" role="note">Academic demonstration: use fictional bank details only. Gigora stores account information for the relevant employer; it does not make bank transfers.</div>
            <form action="<?= site_url('my-applications/payment/' . $application['id']) ?>" method="post" autocomplete="off" onsubmit="return confirm('Submit these bank details? Check the information before continuing.');">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="bank_name" class="form-label">Bank name</label>
                    <input type="text" id="bank_name" name="bank_name" class="form-control" required maxlength="100" placeholder="Demo Bank">
                </div>
                <div class="mb-3">
                    <label for="account_holder" class="form-label">Bank account holder name</label>
                    <input type="text" id="account_holder" name="account_holder" class="form-control" required maxlength="120">
                </div>
                <div class="mb-4">
                    <label for="account_number" class="form-label">Bank account number</label>
                    <input type="text" id="account_number" name="account_number" class="form-control" required inputmode="numeric" pattern="[0-9]{6,20}" minlength="6" maxlength="20" autocomplete="off">
                    <div class="form-text">6–20 digits, no spaces or hyphens. The account number is encrypted before saving.</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Submit details</button>
                    <a class="btn btn-outline-secondary" href="<?= site_url('my-applications/view/' . $application['id']) ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
