<!-- Reports Hub -->
<div class="mb-4">
    <h1 class="page-title">Reports</h1>
    <p class="page-subtitle">Business analytics and summaries</p>
</div>

<div class="row g-3">
    <?php
    $reports = [
        ['page' => 'reports', 'action' => 'sales',           'icon' => 'bi-bag-check',          'color' => '#6366f1', 'bg' => 'rgba(99,102,241,0.1)',  'title' => 'Sales Report',          'desc' => 'All sales by date range, party, or item'],
        ['page' => 'reports', 'action' => 'profit',          'icon' => 'bi-graph-up-arrow',     'color' => '#10b981', 'bg' => 'rgba(16,185,129,0.1)',  'title' => 'Profit & Loss',         'desc' => 'Revenue, COGS, expenses, and net profit'],
        ['page' => 'reports', 'action' => 'stock',           'icon' => 'bi-boxes',              'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,0.1)',  'title' => 'Stock Valuation',       'desc' => 'Current stock levels and value'],
        ['page' => 'reports', 'action' => 'payments',        'icon' => 'bi-cash-stack',         'color' => '#3b82f6', 'bg' => 'rgba(59,130,246,0.1)',  'title' => 'Payments Report',       'desc' => 'Collections by method and account'],
        ['page' => 'reports', 'action' => 'party',           'icon' => 'bi-person-lines-fill',  'color' => '#8b5cf6', 'bg' => 'rgba(139,92,246,0.1)',  'title' => 'Customer Statement',    'desc' => 'Full transaction history per customer'],
        ['page' => 'reports', 'action' => 'itemSales',       'icon' => 'bi-box-seam',           'color' => '#f43f5e', 'bg' => 'rgba(244,63,94,0.1)',  'title' => 'Item Sales Report',     'desc' => 'See who bought an item, how much, and when'],
        ['page' => 'reports', 'action' => 'reconciliation',  'icon' => 'bi-shield-check',       'color' => '#059669', 'bg' => 'rgba(5,150,105,0.1)',   'title' => 'Balance Reconciliation','desc' => 'Verify account balances match payment records'],
        ['page' => 'reports', 'action' => 'accountStatement', 'icon' => 'bi-bank',               'color' => '#0ea5e9', 'bg' => 'rgba(14,165,233,0.1)',  'title' => 'Account Statement',     'desc' => 'Full transaction history per account with running balance'],
        ['page' => 'reports', 'action' => 'expenses',         'icon' => 'bi-receipt',             'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,0.1)',  'title' => 'Expenses Report',       'desc' => 'All expenses by date, category, and account with breakdown'],
        ['page' => 'reports', 'action' => 'salesReturns',     'icon' => 'bi-arrow-return-left',   'color' => '#f43f5e', 'bg' => 'rgba(244,63,94,0.1)',   'title' => 'Sales Returns Report',  'desc' => 'All returned sales with customer breakdown and item details'],
        ['page' => 'reports', 'action' => 'supplierStatement', 'icon' => 'bi-building',             'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,0.1)',  'title' => 'Supplier Statement',    'desc' => 'Full purchase and payment history per supplier with balance'],
        ['page' => 'imei',    'action' => 'index',           'icon' => 'bi-upc-scan',           'color' => '#ec4899', 'bg' => 'rgba(236,72,153,0.1)', 'title' => 'IMEI History',          'desc' => 'Track all devices by serial number'],
    ];
    ?>
    <?php foreach ($reports as $r): ?>
    <div class="col-md-4">
        <a href="?page=<?= $r['page'] ?>&action=<?= $r['action'] ?>" class="text-decoration-none">
            <div class="card" style="transition:transform 0.15s,border-color 0.15s;" onmouseover="this.style.transform='translateY(-2px)';this.style.borderColor='<?= $r['color'] ?>'" onmouseout="this.style.transform='';this.style.borderColor=''">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:48px;height:48px;border-radius:12px;background:<?= $r['bg'] ?>;display:flex;align-items:center;justify-content:center;">
                            <i class="<?= $r['icon'] ?>" style="font-size:1.3rem;color:<?= $r['color'] ?>;"></i>
                        </div>
                        <div>
                            <p class="fw-bold mb-1" style="color:var(--text-main);"><?= $r['title'] ?></p>
                            <p class="mb-0" style="color:var(--text-muted);font-size:0.8rem;"><?= $r['desc'] ?></p>
                        </div>
                        <i class="bi bi-arrow-right ms-auto" style="color:var(--text-muted);"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>
