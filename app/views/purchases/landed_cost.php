<!-- Landed Costs -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Landed Costs</h1><p class="page-subtitle">Shipping, customs, and import charges allocated to purchases</p></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($costs)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calculator fs-2 text-muted d-block mb-2"></i>
            <p class="text-muted">No landed costs recorded yet.</p>
            <p class="text-muted" style="font-size:0.85rem;">Landed costs can be added when creating or viewing a purchase.</p>
        </div>
        <?php else: ?>
        <table class="table mb-0" id="lcTable">
            <thead>
                <tr><th>Purchase</th><th>Supplier</th><th>Type</th><th class="text-end">Amount</th><th>Method</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php foreach ($costs as $lc): ?>
                <tr>
                    <td><a href="?page=purchases&action=detail&id=<?= $lc['purchase_id'] ?>" style="color:var(--primary);text-decoration:none;"><?= $lc['invoice_no'] ?></a></td>
                    <td><?= htmlspecialchars($lc['supplier_name']) ?></td>
                    <td><?= ucfirst(str_replace('_',' ',$lc['cost_type'])) ?></td>
                    <td class="text-end fw-semibold"><?= APP_CURRENCY ?> <?= number_format($lc['amount'], DECIMAL_PLACES) ?></td>
                    <td><?= ucfirst($lc['allocation_method']) ?></td>
                    <td><?= date('d M Y', strtotime($lc['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <script>$(document).ready(() => { $('#lcTable').DataTable({ pageLength:25, language:{search:'',searchPlaceholder:'Search...'} }); });</script>
        <?php endif; ?>
    </div>
</div>
