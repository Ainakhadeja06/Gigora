<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$badge = ['Pending' => 'text-bg-warning', 'Accepted' => 'text-bg-primary', 'Rejected' => 'text-bg-danger', 'On Hold' => 'text-bg-info'];
$id = $application['id'];
$completed = $application['completed_at'] !== null;
?>
<div class="detail-card mx-auto">
    <a class="d-inline-block mb-3" href="<?= site_url($employer ? 'employer/applications' : 'my-applications') ?>">← Back to applications</a>
    <article class="card">
        <div class="card-body p-md-4">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge <?= esc($badge[$application['status']] ?? 'text-bg-secondary', 'attr') ?>"><?= esc($application['status']) ?></span>
                <?php if ($completed): ?><span class="badge text-bg-success">Job completed</span><?php endif; ?>
            </div>
            <h1 class="h2 fw-bold mb-2"><?= esc($application['job_title']) ?></h1>
            <p class="text-secondary"><?= esc($application['company']) ?> · <?= esc($application['location']) ?></p>

            <dl class="row border-top border-bottom py-3 my-3">
                <?php if ($employer): ?>
                    <dt class="col-sm-4">Applicant name</dt><dd class="col-sm-8"><?= esc($application['applicant_name']) ?></dd>
                    <dt class="col-sm-4">Applicant email</dt><dd class="col-sm-8 text-break"><?= esc($application['applicant_email']) ?></dd>
                <?php endif; ?>
                <dt class="col-sm-4">Pay</dt><dd class="col-sm-8">RM <?= number_format((float) $application['pay_amount'], 2) ?> / <?= esc($application['pay_basis']) ?></dd>
                <dt class="col-sm-4">Work date</dt><dd class="col-sm-8"><?= esc($application['work_date']) ?></dd>
                <dt class="col-sm-4">Application date</dt><dd class="col-sm-8"><?= esc($application['created_at']) ?></dd>
                <dt class="col-sm-4">Application status</dt><dd class="col-sm-8"><?= esc($application['status']) ?></dd>
                <dt class="col-sm-4">Job completion</dt><dd class="col-sm-8"><?= $completed ? esc($application['completed_at']) : 'Not completed' ?></dd>
            </dl>

            <?php if ($application['status'] === 'On Hold'): ?>
                <div class="alert alert-info">This applicant is a replacement candidate if an opportunity becomes available.</div>
            <?php endif; ?>

            <?php if ($employer && !$completed): ?>
                <h2 class="h5 fw-semibold">Update application status</h2>
                <form action="<?= site_url('employer/applications/status/' . $id) ?>" method="post" class="row g-2 align-items-end mb-4">
                    <?= csrf_field() ?>
                    <div class="col-sm-8"><label for="status" class="form-label">Selection decision</label>
                        <select class="form-select" name="status" id="status" required>
                            <?php foreach ($statuses as $option): ?>
                                <option value="<?= esc($option, 'attr') ?>" <?= $application['status'] === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-4 d-grid"><button type="submit" class="btn btn-primary">Save status</button></div>
                </form>
                <?php if ($application['status'] === 'Accepted'): ?>
                    <h2 class="h5 fw-semibold">Confirm completed work</h2>
                    <?php if ($application['work_date'] <= date('Y-m-d')): ?>
                        <form action="<?= site_url('employer/applications/complete/' . $id) ?>" method="post" onsubmit="return confirm('Confirm that this applicant has successfully completed the assigned work? This cannot be undone.');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-primary">Mark job completed</button>
                        </form>
                    <?php else: ?>
                        <p class="text-secondary mb-0">Completion can be confirmed on or after the work date.</p>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($completed): ?>
                <div class="alert alert-success">Job completion has been confirmed by the employer.</div>
                <div class="border-top pt-3 mt-3">
                    <h2 class="h5 fw-semibold">Payment details</h2>
                    <?php if (!$employer): ?>
                        <?php if ($paymentSubmitted): ?>
                            <p class="mb-0">Your payment details have been submitted successfully. Kindly wait for the company's HR team to review your details and process your payment.</p>
                        <?php else: ?>
                            <p>Submit your bank account information so the employer can arrange payment.</p>
                            <a class="btn btn-primary" href="<?= site_url('my-applications/payment/' . $id) ?>">Submit payment details</a>
                        <?php endif; ?>
                    <?php elseif ($paymentError): ?>
                        <div class="alert alert-danger mb-0">Payment details cannot be decrypted. Verify the original encryption key.</div>
                    <?php elseif ($payment): ?>
                        <dl class="row mb-2"><dt class="col-sm-4">Bank name</dt><dd class="col-sm-8"><?= esc($payment['bank_name']) ?></dd>
                            <dt class="col-sm-4">Account holder</dt><dd class="col-sm-8"><?= esc($payment['account_holder']) ?></dd>
                            <dt class="col-sm-4">Account number</dt><dd class="col-sm-8"><?= esc($payment['account_number']) ?></dd></dl>
                        <p class="small text-secondary mb-0">For manual payment only. Gigora does not transfer money.</p>
                    <?php else: ?>
                        <p class="text-secondary mb-0">Waiting for the applicant to submit payment details.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </article>
</div>

<?php if (!$employer && $completed && $paymentSubmitted && (int) session()->getFlashdata('payment_success') === (int) $id): ?>
    <!-- The flash flag is only set after the payment details are saved successfully. -->
    <div class="alert alert-success mt-3" id="paymentSuccessFallback" role="status">
        <strong>Payment details submitted successfully!</strong><br>
        Kindly wait for the company's HR team to review your details and process your payment.
    </div>

    <div class="modal fade" id="paymentSuccessModal" tabindex="-1" aria-labelledby="paymentSuccessTitle" aria-describedby="paymentSuccessMessage" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-body text-center p-4 p-md-5">
                    <div class="d-inline-flex justify-content-center align-items-center rounded-circle mb-3" style="width:68px;height:68px;background:#DCEADF;color:#2B6647;font-weight:800;font-size:32px;" aria-hidden="true">✓</div>
                    <h2 class="h4 fw-bold mb-3" id="paymentSuccessTitle">Submission successful!</h2>
                    <p id="paymentSuccessMessage" class="text-secondary mb-4">
                        Your payment details have been submitted successfully. Kindly wait for
                        <strong><?= esc($application['company']) ?></strong>'s HR team to review your submission and process your payment.
                    </p>
                    <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">Got it</button>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var element = document.getElementById('paymentSuccessModal');
        var fallback = document.getElementById('paymentSuccessFallback');
        if (element && window.bootstrap && window.bootstrap.Modal) {
            if (fallback) fallback.classList.add('d-none');
            new window.bootstrap.Modal(element).show();
        }
    });
    </script>
<?php endif; ?>
<?= $this->endSection() ?>
