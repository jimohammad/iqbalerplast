<!-- Purchases List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Purchases</h1><p class="page-subtitle">All purchase invoices from suppliers</p></div>
    <?php if (Auth::can('purchases','add')): ?>
    <a href="?page=purchases&action=create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Purchase</a>
    <?php endif; ?>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card"><p class="stat-label mb-1">Month Invoices</p><p class="stat-value"><?= $stats['count'] ?></p></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><p class="stat-label mb-1">Month Total</p><p class="stat-value" style="font-size:1.2rem;"><?= APP_CURRENCY ?> <?= number_format($stats['total'], DECIMAL_PLACES) ?></p></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><p class="stat-label mb-1">Paid</p><p class="stat-value" style="font-size:1.2rem;color:var(--success);"><?= APP_CURRENCY ?> <?= number_format($stats['paid'], DECIMAL_PLACES) ?></p></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><p class="stat-label mb-1">Payable</p><p class="stat-value" style="font-size:1.2rem;color:var(--warning);"><?= APP_CURRENCY ?> <?= number_format($stats['balance'], DECIMAL_PLACES) ?></p></div></div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="purchases">
            <div class="col-12 col-md-3"><input type="text" name="search" class="form-control form-control-sm" placeholder="Invoice no, supplier..." value="<?= htmlspecialchars($filters['search']) ?>"></div>
            <div class="col-6 col-md-2"><input type="date" name="from_date" class="form-control form-control-sm" value="<?= $filters['from_date'] ?>"></div>
            <div class="col-6 col-md-2"><input type="date" name="to_date" class="form-control form-control-sm" value="<?= $filters['to_date'] ?>"></div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="confirmed" <?= $filters['status']==='confirmed'?'selected':'' ?>>Confirmed</option>
                    <option value="partial"   <?= $filters['status']==='partial'?'selected':'' ?>>Partial</option>
                    <option value="paid"      <?= $filters['status']==='paid'?'selected':'' ?>>Paid</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    <a href="?page=purchases" class="btn btn-outline-secondary btn-sm">✕</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0" id="purchasesTable">
                <thead>
                    <tr>
                        <th>Invoice No</th><th>Date</th><th>Supplier</th><th>Warehouse</th>
                        <th class="text-end">Total</th><th class="text-end">Paid</th>
                        <th class="text-end">Balance</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($purchases)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-5"><i class="bi bi-inbox fs-2 d-block mb-2"></i>No purchases found</td></tr>
                    <?php else: ?>
                    <?php foreach ($purchases as $p): ?>
                    <tr>
                        <td><a href="?page=purchases&action=detail&id=<?= $p['id'] ?>" style="color:var(--primary);font-weight:600;text-decoration:none;"><?= $p['invoice_no'] ?></a></td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:4px 10px;border-radius:6px;font-size:0.78rem;font-weight:600;white-space:nowrap;"><?= date('m/d/Y, h:i A', strtotime($p['created_at'] ?? $p['date'])) ?></span></td>
                        <td><?= htmlspecialchars($p['party_name']) ?></td>
                        <td><?= htmlspecialchars($p['warehouse_name'] ?? '—') ?></td>
                        <td class="text-end fw-semibold"><?= APP_CURRENCY ?> <?= number_format($p['grand_total'], DECIMAL_PLACES) ?></td>
                        <td class="text-end" style="color:var(--success);"><?= APP_CURRENCY ?> <?= number_format($p['paid_amount'], DECIMAL_PLACES) ?></td>
                        <td class="text-end" style="color:<?= $p['balance']>0?'var(--warning)':'var(--success)' ?>;"><?= APP_CURRENCY ?> <?= number_format($p['balance'], DECIMAL_PLACES) ?></td>
                        <td><span class="badge badge-<?= $p['status'] ?> px-2" style="border-radius:6px;"><?= ucfirst($p['status']) ?></span></td>
                        <td>
                            <a href="?page=purchases&action=detail&id=<?= $p['id'] ?>" class="btn btn-sm" style="background:rgba(99,102,241,0.15);color:var(--primary);border:none;"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>$(document).ready(() => { $('#purchasesTable').DataTable({ pageLength:25, order:[[1,'desc']], language:{search:'',searchPlaceholder:'Search...'} }); });</script>
