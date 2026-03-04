<?php
$stats_today = (new Sale())->getStats('today');
$stats_month = (new Sale())->getStats('month');
?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Sales</h1>
        <p class="page-subtitle">Manage all sales invoices</p>
    </div>
    <?php if (Auth::can('sales', 'add')): ?>
    <a href="?page=sales&action=create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Sale
    </a>
    <?php endif; ?>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Today Invoices</p>
            <p class="stat-value"><?= $stats_today['total_invoices'] ?? 0 ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Today Sales</p>
            <p class="stat-value" style="font-size:1.3rem;"><?= APP_CURRENCY ?> <?= number_format($stats_today['total_amount'] ?? 0, DECIMAL_PLACES) ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Month Sales</p>
            <p class="stat-value" style="font-size:1.3rem;"><?= APP_CURRENCY ?> <?= number_format($stats_month['total_amount'] ?? 0, DECIMAL_PLACES) ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Pending Balance</p>
            <p class="stat-value" style="font-size:1.3rem;color:var(--warning);"><?= APP_CURRENCY ?> <?= number_format($stats_month['total_balance'] ?? 0, DECIMAL_PLACES) ?></p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="sales">
            <div class="col-12 col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Invoice no, party, phone..."
                    value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm"
                    value="<?= $filters['from_date'] ?>">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm"
                    value="<?= $filters['to_date'] ?>">
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="confirmed" <?= $filters['status']==='confirmed'?'selected':'' ?>>Confirmed</option>
                    <option value="partial"   <?= $filters['status']==='partial'?'selected':'' ?>>Partial</option>
                    <option value="paid"      <?= $filters['status']==='paid'?'selected':'' ?>>Paid</option>
                    <option value="draft"     <?= $filters['status']==='draft'?'selected':'' ?>>Draft</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    <a href="?page=sales" class="btn btn-outline-secondary btn-sm">✕</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0" id="salesTable">
                <thead>
                    <tr>
                        <th>Invoice No</th>
                        <th>Date</th>
                        <th>Party</th>
                        <th>Warehouse</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No sales found
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($sales as $s): ?>
                    <tr>
                        <td>
                            <a href="?page=sales&action=detail&id=<?= $s['id'] ?>"
                               style="color:var(--primary);font-weight:600;text-decoration:none;">
                                <?= $s['invoice_no'] ?>
                            </a>
                        </td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:4px 10px;border-radius:6px;font-size:0.78rem;font-weight:600;white-space:nowrap;"><?= date('m/d/Y, h:i A', strtotime($s['created_at'])) ?></span></td>
                        <td>
                            <span><?= htmlspecialchars($s['party_name']) ?></span>
                            <?php if ($s['party_phone']): ?>
                            <br><small class="text-muted"><?= $s['party_phone'] ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($s['warehouse_name'] ?? '—') ?></td>
                        <td class="text-end fw-semibold"><?= APP_CURRENCY ?> <?= number_format($s['grand_total'], DECIMAL_PLACES) ?></td>
                        <td class="text-end text-success"><?= APP_CURRENCY ?> <?= number_format($s['paid_amount'], DECIMAL_PLACES) ?></td>
                        <td class="text-end <?= $s['balance'] > 0 ? 'text-warning' : 'text-success' ?>">
                            <?= APP_CURRENCY ?> <?= number_format($s['balance'], DECIMAL_PLACES) ?>
                        </td>
                        <td>
                            <span class="badge badge-<?= $s['status'] ?> px-2 py-1" style="border-radius:6px;font-size:0.75rem;">
                                <?= ucfirst($s['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="?page=sales&action=detail&id=<?= $s['id'] ?>"
                                   class="btn btn-sm" style="background:rgba(99,102,241,0.15);color:var(--primary);border:none;" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="?page=sales&action=print&id=<?= $s['id'] ?>"
                                   target="_blank"
                                   class="btn btn-sm" style="background:rgba(16,185,129,0.15);color:var(--success);border:none;" title="Print">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <?php if (Auth::can('sales', 'delete') && $s['status'] !== 'cancelled'): ?>
                                <a href="?page=sales&action=cancel&id=<?= $s['id'] ?>"
                                   class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:var(--danger);border:none;"
                                   onclick="return confirm('Cancel this sale? Stock will be restored.')" title="Cancel">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                                <?php endif; ?>
                            </div>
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
$(document).ready(function() {
    $('#salesTable').DataTable({
        pageLength: 25,
        order: [[1, 'desc']],
        language: { search: '', searchPlaceholder: 'Search...' },
        columnDefs: [{ orderable: false, targets: [8] }]
    });
});
</script>
