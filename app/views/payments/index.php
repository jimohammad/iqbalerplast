<!-- Payments List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Payments</h1>
        <p class="page-subtitle">All payment transactions</p>
    </div>
    <?php if (Auth::can('payments','add')): ?>
    <a href="?page=payments&action=create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Payment
    </a>
    <?php endif; ?>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <?php
    $totalIn  = 0; $totalOut = 0;
    foreach ($summary as $s) {
        $totalIn += (float) $s['total'];
    }
    ?>
    <?php foreach ($summary as $s): ?>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1"><?= ucfirst(str_replace('_',' ',$s['payment_method'])) ?></p>
            <p class="stat-value" style="font-size:1.2rem;"><?= APP_CURRENCY ?> <?= number_format($s['total'], DECIMAL_PLACES) ?></p>
            <p class="mb-0 text-muted" style="font-size:0.78rem;"><?= $s['count'] ?> transactions</p>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="payments">
            <div class="col-12 col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Payment no, party..." value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
            <div class="col-6 col-md-2">
                <select name="ref_type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="sale"     <?= $filters['ref_type']==='sale'?'selected':'' ?>>Sales</option>
                    <option value="purchase" <?= $filters['ref_type']==='purchase'?'selected':'' ?>>Purchases</option>
                    <option value="expense"  <?= $filters['ref_type']==='expense'?'selected':'' ?>>Expenses</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="<?= $filters['from_date'] ?>">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="<?= $filters['to_date'] ?>">
            </div>
            <div class="col-6 col-md-2">
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    <a href="?page=payments" class="btn btn-outline-secondary btn-sm">✕</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0" id="paymentsTable">
                <thead>
                    <tr>
                        <th>Payment No</th>
                        <th>Date</th>
                        <th>Party</th>
                        <th>Type</th>
                        <th>Method</th>
                        <th>Account</th>
                        <th class="text-end">Amount</th>
                        <th>By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-5">No payments found</td></tr>
                    <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                    <tr>
                        <td>
                            <a href="?page=payments&action=detail&id=<?= $p['id'] ?>"
                               style="color:var(--primary);font-weight:600;text-decoration:none;">
                                <?= $p['payment_no'] ?>
                            </a>
                        </td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:4px 10px;border-radius:6px;font-size:0.78rem;font-weight:600;white-space:nowrap;"><?= date('m/d/Y, h:i A', strtotime($p['created_at'])) ?></span></td>
                        <td><?= htmlspecialchars($p['party_name'] ?? '—') ?></td>
                        <td>
                            <span class="badge" style="background:rgba(99,102,241,0.12);color:var(--primary);">
                                <?= ucfirst($p['ref_type']) ?>
                            </span>
                        </td>
                        <td><?= ucfirst(str_replace('_',' ',$p['payment_method'])) ?></td>
                        <td><?= htmlspecialchars($p['account_name'] ?? '—') ?></td>
                        <td class="text-end fw-semibold" style="color:var(--success);">
                            <?= APP_CURRENCY ?> <?= number_format($p['amount'], DECIMAL_PLACES) ?>
                        </td>
                        <td><small class="text-muted"><?= htmlspecialchars($p['created_by_name'] ?? '—') ?></small></td>
                        <td>
                            <a href="?page=payments&action=detail&id=<?= $p['id'] ?>"
                               class="btn btn-sm" style="background:rgba(99,102,241,0.15);color:var(--primary);border:none;">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(() => {
    $('#paymentsTable').DataTable({ pageLength: 25, order: [[1,'desc']], language: { search: '', searchPlaceholder: 'Search...' } });
});
</script>
