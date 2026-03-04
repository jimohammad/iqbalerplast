<!-- Stock List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Stock List</h1><p class="page-subtitle">Current inventory levels per warehouse</p></div>
    <a href="?page=transfers&action=create" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left-right me-1"></i> Transfer Stock</a>
</div>

<!-- Filter by warehouse -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="page" value="stock">
            <label class="form-label mb-0 text-muted">Warehouse:</label>
            <select name="warehouse_id" class="form-select form-select-sm" style="max-width:200px;" onchange="this.form.submit()">
                <option value="">All Warehouses</option>
                <?php foreach ($warehouses as $w): ?>
                <option value="<?= $w['id'] ?>" <?= $whId == $w['id'] ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0" id="stockTable">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Item</th>
                    <th>Warehouse</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Min Stock</th>
                    <th class="text-center">IMEI</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stockList)): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">No stock data found</td></tr>
                <?php else: ?>
                <?php foreach ($stockList as $i => $s): ?>
                <?php $isLow = (int)$s['quantity'] <= (int)$s['min_stock'] && (int)$s['min_stock'] > 0; ?>
                <tr>
                    <td style="text-align:center;color:var(--text-muted);font-size:0.8rem;"><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= htmlspecialchars($s['warehouse_name']) ?></td>
                    <td class="text-center">
                        <span class="fw-bold" style="font-size:1rem;color:<?= $isLow ? 'var(--danger)' : 'var(--success)' ?>;">
                            <?= $s['quantity'] ?>
                        </span>
                    </td>
                    <td class="text-center text-muted"><?= $s['min_stock'] ?></td>
                    <td class="text-center">
                        <?php if ($s['has_imei']): ?>
                        <a href="?page=imei&warehouse_id=<?= $whId ?>&item_name=<?= urlencode($s['name']) ?>"
                           style="color:var(--primary);font-size:0.8rem;text-decoration:none;">
                            <i class="bi bi-upc-scan me-1"></i>View
                        </a>
                        <?php else: ?>
                        <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($isLow): ?>
                        <span class="badge" style="background:rgba(245,158,11,0.15);color:var(--warning);border-radius:5px;">Low Stock</span>
                        <?php else: ?>
                        <span class="badge badge-paid" style="border-radius:5px;">OK</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script>$(document).ready(() => { $('#stockTable').DataTable({ pageLength: 50, language: { search: '', searchPlaceholder: 'Search...' } }); });</script>
