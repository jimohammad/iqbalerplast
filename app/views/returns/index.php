<!-- Returns List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Sale Returns</h1>
        <p class="page-subtitle">Track returned items and refunds</p>
    </div>
    <?php if (Auth::can('returns','add')): ?>
    <a href="?page=returns&action=create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Return
    </a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="returns">
            <div class="col-6 col-md-3"><input type="date" name="from_date" class="form-control form-control-sm" value="<?= $filters['from_date'] ?>"></div>
            <div class="col-6 col-md-3"><input type="date" name="to_date" class="form-control form-control-sm" value="<?= $filters['to_date'] ?>"></div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="pending"  <?= $filters['status']==='pending'?'selected':'' ?>>Pending</option>
                    <option value="approved" <?= $filters['status']==='approved'?'selected':'' ?>>Approved</option>
                    <option value="rejected" <?= $filters['status']==='rejected'?'selected':'' ?>>Rejected</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    <a href="?page=returns" class="btn btn-outline-secondary btn-sm">✕</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0" id="returnsTable">
            <thead>
                <tr>
                    <th>Return No</th>
                    <th>Date</th>
                    <th>Party</th>
                    <th class="text-end">Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($returns)): ?>
                <tr><td colspan="6" class="text-center text-muted py-5">No returns found</td></tr>
                <?php else: ?>
                <?php foreach ($returns as $r): ?>
                <tr>
                    <td><a href="?page=returns&action=detail&id=<?= $r['id'] ?>" style="color:var(--primary);font-weight:600;text-decoration:none;"><?= $r['return_no'] ?></a></td>
                    <td><span style="background:#e0f2fe;color:#0369a1;padding:4px 10px;border-radius:6px;font-size:0.78rem;font-weight:600;white-space:nowrap;"><?= date('m/d/Y, h:i A', strtotime($r['created_at'] ?? $r['date'])) ?></span></td>
                    <td><?= htmlspecialchars($r['party_name']) ?></td>
                    <td class="text-end fw-semibold"><?= APP_CURRENCY ?> <?= number_format($r['grand_total'], DECIMAL_PLACES) ?></td>
                    <td>
                        <span class="badge badge-<?= $r['status'] === 'approved' ? 'paid' : ($r['status']==='rejected'?'draft':'pending') ?> px-2 py-1" style="border-radius:6px;">
                            <?= ucfirst($r['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="?page=returns&action=print&id=<?= $r['id'] ?>" target="_blank" class="btn btn-sm me-1" style="background:rgba(16,185,129,0.15);color:#059669;border:none;" title="Print">
                            <i class="bi bi-printer"></i>
                        </a>
                        <a href="?page=returns&action=detail&id=<?= $r['id'] ?>" class="btn btn-sm" style="background:rgba(99,102,241,0.15);color:var(--primary);border:none;">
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
<script>$(document).ready(() => { $('#returnsTable').DataTable({ pageLength:25, order:[[2,'desc']], language:{search:'',searchPlaceholder:'Search...'} }); });</script>
