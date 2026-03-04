<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Receipt <?= $payment['payment_no'] ?></title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 12px; color: #1a1a1a;
        background: #fff; padding: 20px;
    }
    .wrap { max-width: 480px; margin: 0 auto; padding: 24px; border: 1px solid #e5e7eb; border-radius: 10px; }

    .receipt-header { text-align: center; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 2px dashed #e5e7eb; }
    .company-name { font-size: 18px; font-weight: 800; color: #1e3a5f; }
    .company-info { font-size: 10px; color: #666; margin-top: 4px; line-height: 1.6; }

    .receipt-title {
        text-align: center;
        font-size: 13px; font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #6366f1;
        margin: 14px 0;
    }

    .receipt-row {
        display: flex; justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px solid #f3f4f6;
        font-size: 11.5px;
    }
    .receipt-row:last-child { border-bottom: none; }
    .receipt-row .lbl { color: #666; }
    .receipt-row .val { font-weight: 600; color: #1a1a1a; text-align: right; }

    .amount-box {
        margin: 18px 0;
        background: linear-gradient(135deg, #eff6ff, #eef2ff);
        border: 2px solid #c7d2fe;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
    }
    .amount-label { font-size: 10px; color: #6366f1; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
    .amount-value { font-size: 26px; font-weight: 800; color: #1e3a5f; margin-top: 4px; }

    .footer {
        text-align: center;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 2px dashed #e5e7eb;
        font-size: 10px;
        color: #888;
    }

    .no-print { text-align: right; margin-bottom: 14px; }
    .no-print button {
        background: #6366f1; color: #fff; border: none;
        padding: 6px 18px; border-radius: 5px; font-size: 13px; cursor: pointer; margin-left: 6px;
    }
    .no-print button.close-btn {
        background: #f3f4f6; color: #444; border: 1px solid #e5e7eb;
    }

    @media print {
        body { padding: 0; background: #fff; }
        .no-print { display: none !important; }
        .wrap { border: none; padding: 0; width: 100%; max-width: 100%; }
        @page { margin: 15mm 18mm 12mm 18mm; }
    }
</style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()"><i>⎙</i> Print</button>
    <button class="close-btn" onclick="window.location='?page=payments'">Close</button>
</div>

<div class="wrap">
    <div class="receipt-header">
        <div class="company-name"><?= htmlspecialchars($settings['company_name'] ?? APP_NAME) ?></div>
        <div class="company-info">
            <?= nl2br(htmlspecialchars($settings['company_address'] ?? '')) ?><br>
            <?= htmlspecialchars($settings['company_phone'] ?? '') ?>
        </div>
    </div>

    <div class="receipt-title">Payment Receipt</div>

    <!-- Payment Type Badge -->
    <?php $isIn = ($payment['payment_type'] ?? 'in') === 'in'; ?>
    <div style="text-align:center;margin-bottom:14px;">
        <span style="display:inline-block;padding:4px 18px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;
            background:<?= $isIn ? '#d1fae5' : '#fee2e2' ?>;color:<?= $isIn ? '#065f46' : '#991b1b' ?>;">
            <?= $isIn ? '↓ Payment In' : '↑ Payment Out' ?>
        </span>
    </div>

    <div class="amount-box">
        <div class="amount-label">Amount <?= $isIn ? 'Received' : 'Paid' ?></div>
        <div class="amount-value"><?= APP_CURRENCY ?> <?= number_format($payment['amount'], DECIMAL_PLACES) ?></div>
    </div>

    <div class="receipt-row">
        <span class="lbl">Receipt No</span>
        <span class="val"><?= $payment['payment_no'] ?></span>
    </div>
    <div class="receipt-row">
        <span class="lbl">Date</span>
        <span class="val"><?= date('d M Y', strtotime($payment['date'])) ?></span>
    </div>
    <div class="receipt-row">
        <span class="lbl">Party</span>
        <span class="val"><?= htmlspecialchars($payment['party_name']) ?></span>
    </div>
    <?php if (!empty($payment['phone_no'])): ?>
    <div class="receipt-row">
        <span class="lbl">Phone</span>
        <span class="val"><?= htmlspecialchars($payment['phone_no']) ?></span>
    </div>
    <?php endif; ?>
    <div class="receipt-row">
        <span class="lbl">Method</span>
        <span class="val"><?= ucfirst(str_replace('_', ' ', $payment['payment_method'])) ?></span>
    </div>
    <div class="receipt-row">
        <span class="lbl">Account</span>
        <span class="val"><?= htmlspecialchars($payment['account_name']) ?></span>
    </div>
    <?php if ($payment['cheque_no']): ?>
    <div class="receipt-row">
        <span class="lbl">Cheque No</span>
        <span class="val"><?= htmlspecialchars($payment['cheque_no']) ?></span>
    </div>
    <?php endif; ?>
    <?php if ($payment['notes']): ?>
    <div class="receipt-row">
        <span class="lbl">Notes</span>
        <span class="val"><?= htmlspecialchars($payment['notes']) ?></span>
    </div>
    <?php endif; ?>

    <div class="footer">
        <p><?= htmlspecialchars($settings['invoice_footer'] ?? 'Thank you!') ?></p>
        <p style="margin-top:4px;">Printed <?= date('d M Y, h:i A') ?></p>
    </div>
</div>

<script>
    // Auto print on load
    window.addEventListener('load', () => {
        setTimeout(() => window.print(), 400);
    });
</script>
</body>
</html>
