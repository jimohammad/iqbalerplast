<?php
function money($v) { return APP_CURRENCY . ' ' . number_format($v, DECIMAL_PLACES); }
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="?page=sales" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <span class="page-title"><?= $sale['invoice_no'] ?></span>
        <span class="badge ms-2 badge-<?= $sale['status'] ?> px-2 py-1" style="border-radius:6px;">
            <?= ucfirst($sale['status']) ?>
        </span>
    </div>
    <div class="d-flex gap-2">
        <?php if ($sale['status'] !== 'cancelled' && $sale['status'] !== 'paid' && $sale['balance'] > 0): ?>
        <button class="btn btn-sm btn-success" onclick="document.getElementById('paymentModal').classList.add('show')">
            <i class="bi bi-cash me-1"></i> Add Payment
        </button>
        <?php endif; ?>
        <?php if ($sale['status'] === 'paid'): ?>
        <span class="btn btn-sm btn-success disabled" title="Invoice is locked — fully paid">
            <i class="bi bi-lock-fill me-1"></i> Locked
        </span>
        <?php endif; ?>
        <a href="?page=sales&action=print&id=<?= $sale['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-printer me-1"></i> Print
        </a>
        <?php if (Auth::can('sales','delete') && $sale['status'] !== 'cancelled' && $sale['status'] !== 'paid'): ?>
        <a href="?page=sales&action=cancel&id=<?= $sale['id'] ?>"
           onclick="return confirm('Cancel this sale?')"
           class="btn btn-sm btn-outline-danger">
            <i class="bi bi-x-circle me-1"></i> Cancel
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <!-- Invoice Info -->
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span>Invoice Details</span>
                <small class="text-muted"><?= date('d M Y', strtotime($sale['date'])) ?></small>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1" style="color:var(--text-muted);font-size:0.8rem;">CUSTOMER</p>
                        <p class="mb-0 fw-semibold"><?= htmlspecialchars($sale['party_name']) ?></p>
                        <?php if ($sale['party_phone']): ?>
                        <p class="mb-0 text-muted" style="font-size:0.85rem;"><?= $sale['party_phone'] ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1" style="color:var(--text-muted);font-size:0.8rem;">WAREHOUSE</p>
                        <p class="mb-0"><?= htmlspecialchars($sale['warehouse_name'] ?? '—') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="card">
            <div class="card-header">Items</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Disc</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sale['items'] as $i => $item): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td>
                                <span class="fw-semibold"><?= htmlspecialchars($item['item_name']) ?></span>
                                <?php if ($item['sku']): ?>
                                <br><small class="text-muted"><?= $item['sku'] ?></small>
                                <?php endif; ?>
                                <?php if ($item['imei_list']): ?>
                                <br>
                                <?php foreach (explode('||', $item['imei_list']) as $imei): ?>
                                <span class="badge" style="background:rgba(99,102,241,0.12);color:var(--primary);font-size:0.72rem;margin:1px;">
                                    <i class="bi bi-upc-scan me-1"></i><?= trim($imei) ?>
                                </span>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= $item['quantity'] ?></td>
                            <td class="text-end"><?= money($item['unit_price']) ?></td>
                            <td class="text-end"><?= $item['discount'] > 0 ? money($item['discount']) : '—' ?></td>
                            <td class="text-end fw-semibold"><?= money($item['total']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end text-muted">Subtotal</td>
                            <td class="text-end"><?= money($sale['subtotal']) ?></td>
                        </tr>
                        <?php if ($sale['discount'] > 0): ?>
                        <tr>
                            <td colspan="5" class="text-end text-muted">Discount</td>
                            <td class="text-end text-danger">- <?= money($sale['discount']) ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="5" class="text-end fw-bold" style="font-size:1rem;">Grand Total</td>
                            <td class="text-end fw-bold" style="font-size:1rem;"><?= money($sale['grand_total']) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Payment Summary -->
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Payment Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total</span>
                    <span class="fw-semibold"><?= money($sale['grand_total']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Paid</span>
                    <span style="color:var(--success);font-weight:600;"><?= money($sale['paid_amount']) ?></span>
                </div>
                <hr style="border-color:var(--border-color);">
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Balance</span>
                    <span style="font-weight:700;color:<?= $sale['balance'] > 0 ? 'var(--warning)' : 'var(--success)' ?>;">
                        <?= money($sale['balance']) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="card">
            <div class="card-header">Payments</div>
            <div class="card-body p-0">
                <?php if (empty($sale['payments'])): ?>
                <p class="text-muted text-center py-3 mb-0">No payments recorded</p>
                <?php else: ?>
                <?php foreach ($sale['payments'] as $pay): ?>
                <div class="d-flex justify-content-between px-3 py-2" style="border-bottom:1px solid var(--border-color);">
                    <div>
                        <p class="mb-0" style="font-size:0.82rem;font-weight:500;"><?= $pay['payment_no'] ?></p>
                        <small class="text-muted"><?= date('d M Y', strtotime($pay['date'])) ?> · <?= ucfirst(str_replace('_',' ',$pay['payment_method'])) ?></small>
                    </div>
                    <span style="color:var(--success);font-weight:600;"><?= money($pay['amount']) ?></span>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($sale['notes']): ?>
        <div class="card mt-3">
            <div class="card-header">Notes</div>
            <div class="card-body">
                <p class="mb-0 text-muted" style="font-size:0.85rem;"><?= nl2br(htmlspecialchars($sale['notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Payment Modal -->
<div style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:none;align-items:center;justify-content:center;" id="paymentModal">
    <div style="background:var(--bg-card);border-radius:12px;padding:24px;width:380px;border:1px solid var(--border-color);">
        <h5 class="mb-4">Add Payment</h5>
        <form id="paymentForm">
            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" id="payAmt" class="form-control" step="0.001"
                    value="<?= $sale['balance'] ?>" min="0.001" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select id="payMethod" class="form-select">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="card">Card</option>
                    <option value="mobile_wallet">Mobile Wallet</option>
                    <option value="cheque">Cheque</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Account</label>
                <select id="payAccount" class="form-select">
                    <?php foreach ($accounts as $acc): ?>
                    <option value="<?= $acc['id'] ?>"><?= htmlspecialchars($acc['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" id="payDate" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label">Notes</label>
                <input type="text" id="payNotes" class="form-control" placeholder="Optional">
            </div>
            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary"
                    onclick="document.getElementById('paymentModal').style.display='none'">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitPayment()">Save Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('paymentModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
// override classList.add('show') for this modal to use display
const pm = document.getElementById('paymentModal');
const orig = pm.classList.add.bind(pm.classList);
pm.classList.add = function(cls) {
    if (cls === 'show') this.style.display = 'flex';
    else orig(cls);
};

function submitPayment() {
    const btn  = event.target;
    btn.disabled = true;
    btn.textContent = 'Saving...';

    fetch('?page=sales&action=addPayment', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            sale_id:        '<?= $sale['id'] ?>',
            amount:         document.getElementById('payAmt').value,
            account_id:     document.getElementById('payAccount').value,
            payment_method: document.getElementById('payMethod').value,
            date:           document.getElementById('payDate').value,
            notes:          document.getElementById('payNotes').value,
        })
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            location.reload();
        } else {
            alert('Error: ' + (res.error || 'Unknown error'));
            btn.disabled = false;
            btn.textContent = 'Save Payment';
        }
    });
}
</script>
