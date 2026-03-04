<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice <?= $sale['invoice_no'] ?></title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 12px; color: #1a1a1a;
        background: #fff; padding: 20px;
    }
    .invoice-wrap { max-width: 680px; margin: 0 auto; padding: 24px; }

    /* Header */
    .inv-header { display: flex; justify-content: space-between; margin-bottom: 16px; }
    .company-name { font-size: 17px; font-weight: 800; color: #1e3a5f; }
    .company-info { font-size: 11px; color: #555; margin-top: 4px; line-height: 1.6; }
    .inv-title { text-align: right; }
    .inv-title h1 { font-size: 24px; font-weight: 800; color: #3b82f6; letter-spacing: 1px; }
    .inv-title p { font-size: 11px; color: #555; margin-top: 4px; line-height: 1.6; }

    /* Party Info */
    .party-section { display: flex; justify-content: space-between; margin-bottom: 14px; }
    .party-box { background: #f8f9ff; border: 1px solid #e0e7ff; border-radius: 8px; padding: 12px 16px; min-width: 200px; }
    .party-box label { font-size: 10px; font-weight: 700; text-transform: uppercase; color: #6366f1; letter-spacing: 0.5px; }
    .party-box p { font-size: 12px; font-weight: 600; color: #1a1a1a; margin-top: 2px; }
    .party-box small { color: #666; }

    /* Items Table */
    table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    thead th {
        background: #1e3a5f; color: #fff;
        padding: 8px 10px; font-size: 11px;
        text-transform: uppercase; letter-spacing: 0.4px;
    }
    tbody td { padding: 7px 10px; border-bottom: 1px solid #f0f0f0; font-size: 12px; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:nth-child(even) { background: #f8f9ff; }
    .imei-badge {
        background: #eff6ff; border: 1px solid #bfdbfe;
        color: #1d4ed8; border-radius: 4px;
        padding: 1px 6px; font-size: 10px; display: inline-block; margin: 1px;
    }

    /* Totals */
    .totals-section { display: flex; justify-content: flex-end; margin-bottom: 14px; }
    .totals-box { min-width: 240px; }
    .total-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 12px; border-bottom: 1px solid #f0f0f0; }
    .total-row:last-child { border-bottom: none; }
    .total-row.grand { font-size: 14px; font-weight: 800; color: #1e3a5f; border-top: 2px solid #1e3a5f; padding-top: 8px; margin-top: 4px; }
    .total-row .label { color: #666; }

    /* Payment Status */
    .payment-status { margin-bottom: 20px; }
    .status-badge {
        display: inline-block; padding: 4px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .status-paid    { background: #d1fae5; color: #065f46; }
    .status-partial { background: #fef3c7; color: #92400e; }
    .status-confirmed { background: #dbeafe; color: #1e40af; }

    /* Footer */
    .inv-footer { border-top: 1px solid #e5e7eb; padding-top: 12px; text-align: center; color: #888; font-size: 11px; }

    @media print {
        body { padding: 0; background: #fff; }
        .no-print { display: none !important; }
        .invoice-wrap { padding: 0; width: 100%; max-width: 100%; }
        @page { margin: 15mm 18mm 12mm 18mm; }
    }
</style>
</head>
<body>
<div class="no-print" style="text-align:right;margin-bottom:12px;">
    <button onclick="window.print()"
        style="background:#3b82f6;color:#fff;border:none;padding:7px 20px;border-radius:5px;font-size:13px;cursor:pointer;">
        <b>⎙ Print</b>
    </button>
    <button onclick="window.close()"
        style="background:#f3f4f6;color:#444;border:1px solid #e5e7eb;padding:7px 20px;border-radius:5px;font-size:13px;cursor:pointer;margin-left:6px;">
        Close
    </button>
</div>

<div class="invoice-wrap">
    <!-- Header -->
    <div class="inv-header">
        <div>
            <div class="company-name"><?= htmlspecialchars($settings['company_name'] ?? APP_NAME) ?></div>
            <div class="company-info">
                <?= nl2br(htmlspecialchars($settings['company_address'] ?? '')) ?><br>
                <?= htmlspecialchars($settings['company_phone'] ?? '') ?><br>
                <?= htmlspecialchars($settings['company_email'] ?? '') ?>
            </div>
        </div>
        <div class="inv-title">
            <h1>INVOICE</h1>
            <p>
                <strong># <?= $sale['invoice_no'] ?></strong><br>
                Date: <?= date('d M Y', strtotime($sale['date'])) ?><br>
                Warehouse: <?= htmlspecialchars($sale['warehouse_name'] ?? '—') ?>
            </p>
        </div>
    </div>

    <!-- Party Info -->
    <div class="party-section">
        <div class="party-box">
            <label>Bill To</label>
            <p><?= htmlspecialchars($sale['party_name']) ?></p>
            <?php if ($sale['party_phone']): ?>
            <small><?= $sale['party_phone'] ?></small>
            <?php endif; ?>
            <?php if ($sale['party_address']): ?>
            <br><small><?= nl2br(htmlspecialchars($sale['party_address'])) ?></small>
            <?php endif; ?>
        </div>
        <div class="party-box">
            <label>Payment Status</label>
            <p style="margin-top:6px;">
                <span class="status-badge status-<?= $sale['status'] ?>">
                    <?= ucfirst($sale['status']) ?>
                </span>
            </p>
            <?php if ($sale['balance'] > 0): ?>
            <small style="color:#dc2626;">Balance: <?= APP_CURRENCY ?> <?= number_format($sale['balance'], DECIMAL_PLACES) ?></small>
            <?php endif; ?>
        </div>
    </div>

    <!-- Items -->
    <table>
        <thead>
            <tr>
                <th style="width:30px;">#</th>
                <th>Description</th>
                <th style="width:50px;text-align:center;">Qty</th>
                <th style="width:100px;text-align:right;">Price</th>
                <th style="width:110px;text-align:right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sale['items'] as $i => $item): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td>
                    <strong><?= htmlspecialchars($item['item_name']) ?></strong>
                    <?php if ($item['sku']): ?>
                    <br><small style="color:#888;"><?= $item['sku'] ?></small>
                    <?php endif; ?>
                    <?php /* IMEI not printed on invoice - stored for internal records only */ ?>
                </td>
                <td style="text-align:center;"><?= $item['quantity'] ?></td>
                <td style="text-align:right;"><?= number_format($item['unit_price'], DECIMAL_PLACES) ?></td>
                <td style="text-align:right;font-weight:600;"><?= number_format($item['total'], DECIMAL_PLACES) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totals -->
    <div class="totals-section">
        <div class="totals-box">
            <div class="total-row">
                <span class="label">Subtotal</span>
                <span><?= APP_CURRENCY ?> <?= number_format($sale['subtotal'], DECIMAL_PLACES) ?></span>
            </div>
            <?php if ($sale['discount'] > 0): ?>
            <div class="total-row">
                <span class="label">Discount</span>
                <span style="color:#dc2626;">- <?= APP_CURRENCY ?> <?= number_format($sale['discount'], DECIMAL_PLACES) ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row grand">
                <span>Total</span>
                <span><?= APP_CURRENCY ?> <?= number_format($sale['grand_total'], DECIMAL_PLACES) ?></span>
            </div>
            <?php if ($sale['paid_amount'] > 0): ?>
            <div class="total-row" style="color:#059669;">
                <span class="label">Paid</span>
                <span><?= APP_CURRENCY ?> <?= number_format($sale['paid_amount'], DECIMAL_PLACES) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($sale['balance'] > 0): ?>
            <div class="total-row" style="color:#dc2626;font-weight:700;">
                <span>Balance Due</span>
                <span><?= APP_CURRENCY ?> <?= number_format($sale['balance'], DECIMAL_PLACES) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($sale['prev_balance'] > 0): ?>
            <div class="total-row" style="color:#92400e;border-top:1px dashed #fde68a;padding-top:6px;margin-top:4px;">
                <span class="label">Previous Balance</span>
                <span><?= APP_CURRENCY ?> <?= number_format($sale['prev_balance'], DECIMAL_PLACES) ?></span>
            </div>
            <div class="total-row" style="color:#7c3aed;font-weight:800;font-size:13px;border-top:2px solid #7c3aed;padding-top:6px;margin-top:2px;">
                <span>Total Outstanding</span>
                <span><?= APP_CURRENCY ?> <?= number_format($sale['total_balance'], DECIMAL_PLACES) ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($sale['payments'])): ?>
    <div style="margin-bottom:16px;">
        <p style="font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">PAYMENT HISTORY</p>
        <?php foreach ($sale['payments'] as $pay): ?>
        <div style="display:flex;justify-content:space-between;font-size:11px;padding:3px 0;border-bottom:1px solid #f0f0f0;">
            <span><?= date('d M Y', strtotime($pay['date'])) ?> — <?= ucfirst(str_replace('_',' ',$pay['payment_method'])) ?> (<?= $pay['account_name'] ?>)</span>
            <span style="color:#059669;font-weight:600;"><?= APP_CURRENCY ?> <?= number_format($pay['amount'], DECIMAL_PLACES) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($sale['notes']): ?>
    <div style="margin-bottom:16px;padding:10px;background:#fffbeb;border:1px solid #fde68a;border-radius:6px;">
        <p style="font-size:11px;color:#888;font-weight:700;margin-bottom:3px;">NOTES</p>
        <p style="font-size:12px;color:#555;"><?= nl2br(htmlspecialchars($sale['notes'])) ?></p>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="inv-footer">
        <p><?= htmlspecialchars($settings['invoice_footer'] ?? 'Thank you for your business!') ?></p>
        <p style="margin-top:4px;">Printed on <?= date('d M Y, h:i A') ?> by <?= Auth::name() ?></p>
    </div>
</div>
<?php if (isset($_GET['autoprint'])): ?>
<script>window.addEventListener('load', () => setTimeout(() => window.print(), 400));</script>
<?php endif; ?>
</body>
</html>
