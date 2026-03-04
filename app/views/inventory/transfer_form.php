<!-- New Transfer Form -->
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="?page=transfers" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h1 class="page-title mb-0">New Stock Transfer</h1>
</div>

<form method="POST" action="?page=transfers&action=store">
<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">Transfer Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">From Warehouse <span class="text-danger">*</span></label>
                        <select name="from_warehouse_id" class="form-select" required>
                            <option value="">Select...</option>
                            <?php foreach ($warehouses as $w): ?>
                            <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">To Warehouse <span class="text-danger">*</span></label>
                        <select name="to_warehouse_id" class="form-select" required>
                            <option value="">Select...</option>
                            <?php foreach ($warehouses as $w): ?>
                            <option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <input type="text" name="notes" class="form-control" placeholder="Optional">
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Items to Transfer</span>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addTransferRow()">+ Add Row</button>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Item</th><th style="width:100px;">Quantity</th><th style="width:40px;"></th></tr></thead>
                    <tbody id="transferBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <button type="submit" class="btn btn-primary w-100 mb-2">Complete Transfer</button>
                <a href="?page=transfers" class="btn btn-outline-secondary w-100">Cancel</a>
            </div>
        </div>
    </div>
</div>
</form>

<script>
let tRowCount = 0;
function addTransferRow() {
    tRowCount++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <select name="items[${tRowCount}][item_id]" class="form-select form-select-sm" required>
                <option value="">Select item...</option>
                <?php foreach ($items as $it): ?>
                <option value="<?= $it['id'] ?>"><?= htmlspecialchars($it['name']) ?> (Stock: <?= $it['total_stock'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input type="number" name="items[${tRowCount}][quantity]" class="form-control form-control-sm" min="1" value="1" required></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('tr').remove()">×</button></td>
    `;
    document.getElementById('transferBody').appendChild(tr);
}
addTransferRow();
</script>
