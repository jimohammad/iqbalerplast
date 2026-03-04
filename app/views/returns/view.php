<!-- Return View -->
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="?page=returns" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h1 class="page-title mb-0"><?= $return['return_no'] ?></h1>
    <span class="badge badge-<?= $return['status'] === 'approved' ? 'paid' : 'pending' ?> px-2 py-1" style="border-radius:6px;">
        <?= ucfirst($return['status']) ?>
    </span>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6"><p class="text-muted mb-1" style="font-size:0.8rem;">CUSTOMER</p><p class="fw-semibold"><?= htmlspecialchars($return['party_name']) ?></p></div>
                    <div class="col-6"><p class="text-muted mb-1" style="font-size:0.8rem;">DATE</p><p><?= date('d M Y', strtotime($return['date'])) ?></p></div>
                    <div class="col-6"><p class="text-muted mb-1" style="font-size:0.8rem;">ORIGINAL INVOICE</p><p><?= $return['original_invoice'] ?? '—' ?></p></div>
                    <div class="col-6"><p class="text-muted mb-1" style="font-size:0.8rem;">WAREHOUSE</p><p><?= htmlspecialchars($return['warehouse_name'] ?? '—') ?></p></div>
                    <?php if ($return['reason']): ?>
                    <div class="col-12"><p class="text-muted mb-1" style="font-size:0.8rem;">REASON</p><p><?= nl2br(htmlspecialchars($return['reason'])) ?></p></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Returned Items</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>#</th><th>Item</th><th class="text-center">Qty</th><th class="text-end">Price</th><th class="text-end">Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($return['items'] as $i => $item): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td>
                                <?= htmlspecialchars($item['item_name']) ?>
                                <?php if ($item['imei_list']): ?>
                                <br>
                                <?php foreach (explode('||', $item['imei_list']) as $imei): ?>
                                <span class="badge" style="background:rgba(239,68,68,0.12);color:var(--danger);font-size:0.72rem;"><?= trim($imei) ?></span>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= $item['quantity'] ?></td>
                            <td class="text-end"><?= APP_CURRENCY ?> <?= number_format($item['unit_price'], DECIMAL_PLACES) ?></td>
                            <td class="text-end fw-semibold"><?= APP_CURRENCY ?> <?= number_format($item['total'], DECIMAL_PLACES) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total</td>
                            <td class="text-end fw-bold"><?= APP_CURRENCY ?> <?= number_format($return['grand_total'], DECIMAL_PLACES) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
