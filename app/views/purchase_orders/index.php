<!-- Purchase Orders List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Purchase Orders</h1>
        <p class="page-subtitle">Track overseas supplier orders in AED or USD before goods arrive</p>
    </div>
    <a href="?page=purchaseorders&action=create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Purchase Order
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="purchaseorders">
            <div class="col-md-3">
                <label class="form-label" style="font-weight:600;font-size:0.82rem;">Search</label>
                <input type="text" name="search" class="form-control" placeholder="PO no, supplier, ref..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label" style="font-weight:600;font-size:0.82rem;">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="draft"     <?= ($status??'')==='draft'     ?'selected':'' ?>>Draft</option>
                    <option value="paid"      <?= ($status??'')==='paid'      ?'selected':'' ?>>Paid — Awaiting Goods</option>
                    <option value="converted" <?= ($status??'')==='converted' ?'selected':'' ?>>Converted</option>
                    <option value="cancelled" <?= ($status??'')==='cancelled' ?'selected':'' ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" style="font-weight:600;font-size:0.82rem;">From</label>
                <input type="date" name="from_date" class="form-control" value="<?= $fromDate ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label" style="font-weight:600;font-size:0.82rem;">To</label>
                <input type="date" name="to_date" class="form-control" value="<?= $toDate ?? '' ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
            </div>
            <div class="col-md-1">
                <a href="?page=purchaseorders" class="btn w-100" style="border:1.5px solid #e5e7eb;color:#64748b;">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Status counts -->
<?php
$counts = ['draft'=>0,'paid'=>0,'converted'=>0,'cancelled'=>0];
foreach ($orders as $o) { if (isset($counts[$o['status']])) $counts[$o['status']]++; }
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Draft</p>
            <p class="stat-value" style="color:#64748b;"><?= $counts['draft'] ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Paid — Awaiting Goods</p>
            <p class="stat-value" style="color:#f59e0b;"><?= $counts['paid'] ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Converted</p>
            <p class="stat-value" style="color:#10b981;"><?= $counts['converted'] ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <p class="stat-label mb-1">Cancelled</p>
            <p class="stat-value" style="color:#94a3b8;"><?= $counts['cancelled'] ?></p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <i class="bi bi-file-earmark-text" style="font-size:2.5rem;color:#cbd5e1;"></i>
            <p class="mt-3 mb-0" style="color:#94a3b8;">No purchase orders found.</p>
            <a href="?page=purchaseorders&action=create" class="btn btn-primary mt-3">Create First PO</a>
        </div>
        <?php else: ?>
        <table style="width:100%;border-collapse:collapse;font-size:0.83rem;">
            <thead>
                <tr>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;">PO No</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;">Date</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;">Supplier</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;">Ref</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;text-align:center;">Currency</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;text-align:right;">Amount</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;text-align:right;">KWD</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;text-align:center;">Status</th>
                    <th style="padding:10px 14px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;background:#f8fafc;border-bottom:2px solid #e2e8f0;text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <?php
                $stColor = match($o['status']) {
                    'draft'     => ['#e0e7ff','#3730a3','Draft'],
                    'paid'      => ['#fef3c7','#92400e','Paid — Awaiting'],
                    'converted' => ['#d1fae5','#065f46','Converted'],
                    'cancelled' => ['#f1f5f9','#94a3b8','Cancelled'],
                    default     => ['#f1f5f9','#64748b',$o['status']],
                };
                ?>
                <tr style="background:#fff;" onmouseover="this.style.background='#f8faff'" onmouseout="this.style.background='#fff'">
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;">
                        <a href="?page=purchaseorders&action=show&id=<?= $o['id'] ?>"
                           style="font-family:'JetBrains Mono',monospace;font-size:0.8rem;font-weight:700;color:#6366f1;text-decoration:none;">
                            <?= htmlspecialchars($o['po_no']) ?>
                        </a>
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;color:#475569;white-space:nowrap;">
                        <?= date('d M Y', strtotime($o['date'])) ?>
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;font-weight:600;color:#1e293b;">
                        <?= htmlspecialchars($o['supplier_name']) ?>
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;color:#94a3b8;font-size:0.78rem;font-family:'JetBrains Mono',monospace;">
                        <?= htmlspecialchars($o['supplier_ref'] ?? '—') ?>
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;text-align:center;">
                        <span style="background:<?= $o['currency']==='AED' ? '#dbeafe' : '#fef9c3' ?>;color:<?= $o['currency']==='AED' ? '#1d4ed8' : '#854d0e' ?>;padding:2px 9px;border-radius:6px;font-size:0.72rem;font-weight:700;">
                            <?= $o['currency'] ?>
                        </span>
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;text-align:right;font-weight:700;color:#f59e0b;">
                        <?= number_format($o['subtotal_foreign'], 3) ?>
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;text-align:right;color:#475569;">
                        <?= number_format($o['subtotal_kwd'], 3) ?> KWD
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;text-align:center;">
                        <span style="background:<?= $stColor[0] ?>;color:<?= $stColor[1] ?>;padding:2px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;">
                            <?= $stColor[2] ?>
                        </span>
                    </td>
                    <td style="padding:9px 14px;border-bottom:1px solid #cbd5e1;text-align:center;">
                        <a href="?page=purchaseorders&action=show&id=<?= $o['id'] ?>"
                           style="color:#6366f1;font-size:1rem;margin:0 4px;" title="View"><i class="bi bi-eye"></i></a>
                        <?php if ($o['status'] !== 'converted' && $o['status'] !== 'cancelled'): ?>
                        <a href="?page=purchaseorders&action=convert&id=<?= $o['id'] ?>"
                           onclick="return confirm('Convert this PO to a Purchase Invoice? Stock will be updated.')"
                           style="color:#10b981;font-size:1rem;margin:0 4px;" title="Convert to Invoice">
                           <i class="bi bi-arrow-repeat"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
