<!-- Discounts -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Discounts</h1><p class="page-subtitle">Manage promo and customer discounts</p></div>
    <button class="btn btn-primary" onclick="document.getElementById('newDiscForm').style.display='block'">
        <i class="bi bi-plus-lg me-1"></i> New Discount
    </button>
</div>

<!-- New Form -->
<div class="card mb-4" id="newDiscForm" style="display:none;">
    <div class="card-header d-flex justify-content-between">
        <span>New Discount</span>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="this.closest('.card').style.display='none'">✕</button>
    </div>
    <div class="card-body">
        <form method="POST" action="?page=discounts&action=store">
    <?= Auth::csrfField() ?>
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="percentage">Percentage %</option>
                        <option value="fixed">Fixed Amount</option>
                    </select>
                </div>
                <div class="col-md-2"><label class="form-label">Value</label><input type="number" name="value" class="form-control" step="0.01" required></div>
                <div class="col-md-2">
                    <label class="form-label">Applies To</label>
                    <select name="applies_to" class="form-select">
                        <option value="all">All Items</option>
                        <option value="category">Category</option>
                        <option value="item">Specific Item</option>
                        <option value="party">Specific Party</option>
                    </select>
                </div>
                <div class="col-md-2"><label class="form-label">Valid From</label><input type="date" name="start_date" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Valid Until</label><input type="date" name="end_date" class="form-control"></div>
                <div class="col-12"><button type="submit" class="btn btn-primary btn-sm">Create Discount</button></div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($discounts)): ?>
        <div class="text-center py-5"><i class="bi bi-tag fs-2 text-muted d-block mb-2"></i><p class="text-muted">No discounts configured.</p></div>
        <?php else: ?>
        <table class="table mb-0" id="discTable">
            <thead><tr><th>Name</th><th>Type</th><th>Value</th><th>Applies To</th><th>Valid Period</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($discounts as $d): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($d['name']) ?></td>
                    <td><?= ucfirst($d['type']) ?></td>
                    <td><?= $d['type'] === 'percentage' ? $d['value'] . '%' : APP_CURRENCY . ' ' . number_format($d['value'], DECIMAL_PLACES) ?></td>
                    <td><?= ucfirst(str_replace('_',' ',$d['applies_to'])) ?></td>
                    <td>
                        <?php if ($d['start_date'] || $d['end_date']): ?>
                        <?= $d['start_date'] ? date('d M Y', strtotime($d['start_date'])) : '∞' ?> — <?= $d['end_date'] ? date('d M Y', strtotime($d['end_date'])) : '∞' ?>
                        <?php else: ?>
                        <span class="text-muted">Always</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (Auth::can('settings','delete')): ?>
                        <a href="?page=discounts&action=delete&id=<?= $d['id'] ?>"
                           onclick="return confirm('Remove this discount?')"
                           class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:var(--danger);border:none;">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <script>$(document).ready(() => { $('#discTable').DataTable({ pageLength:25, language:{search:'',searchPlaceholder:'Search...'} }); });</script>
        <?php endif; ?>
    </div>
</div>
