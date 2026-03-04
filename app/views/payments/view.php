<!-- Payment View -->
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="?page=payments" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h1 class="page-title mb-0"><?= $payment['payment_no'] ?></h1>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Payment Details</div>
            <div class="card-body">
                <table class="table table-borderless mb-0" style="font-size:0.9rem;">
                    <tr>
                        <td style="color:var(--text-muted);width:40%;">Payment No</td>
                        <td class="fw-semibold"><?= $payment['payment_no'] ?></td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted);">Date</td>
                        <td><?= date('d M Y', strtotime($payment['date'])) ?></td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted);">Party</td>
                        <td class="fw-semibold"><?= htmlspecialchars($payment['party_name'] ?? '—') ?></td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted);">Type</td>
                        <td><?= ucfirst($payment['ref_type']) ?></td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted);">Account</td>
                        <td><?= htmlspecialchars($payment['account_name'] ?? '—') ?></td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-muted);">Method</td>
                        <td><?= ucfirst(str_replace('_',' ',$payment['payment_method'])) ?></td>
                    </tr>
                    <?php if ($payment['cheque_no']): ?>
                    <tr>
                        <td style="color:var(--text-muted);">Cheque No</td>
                        <td><?= $payment['cheque_no'] ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td style="color:var(--text-muted);">Amount</td>
                        <td style="font-size:1.1rem;font-weight:700;color:var(--success);">
                            <?= APP_CURRENCY ?> <?= number_format($payment['amount'], DECIMAL_PLACES) ?>
                        </td>
                    </tr>
                    <?php if ($payment['notes']): ?>
                    <tr>
                        <td style="color:var(--text-muted);">Notes</td>
                        <td><?= nl2br(htmlspecialchars($payment['notes'])) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td style="color:var(--text-muted);">Recorded by</td>
                        <td><?= htmlspecialchars($payment['created_by_name'] ?? '—') ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
