<?php
// Format currency helper
function money($val) {
    return APP_CURRENCY . ' ' . number_format($val, DECIMAL_PLACES);
}
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Welcome back, <?= Auth::name() ?> — <?= date('l, d F Y') ?></p>
    </div>
</div>

<!-- Stat Cards Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p class="stat-label mb-1">Today's Sales</p>
                    <p class="stat-value"><?= money($todaySales['total']) ?></p>
                </div>
                <div class="stat-icon" style="background:rgba(99,102,241,0.15);">
                    <i class="bi bi-bag-check" style="color:#6366f1;"></i>
                </div>
            </div>
            <p class="mb-0" style="color:var(--text-muted);font-size:0.8rem;">
                <i class="bi bi-receipt me-1"></i><?= $todaySales['count'] ?> invoices today
            </p>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p class="stat-label mb-1">Today's Purchases</p>
                    <p class="stat-value"><?= money($todayPurchases['total']) ?></p>
                </div>
                <div class="stat-icon" style="background:rgba(16,185,129,0.15);">
                    <i class="bi bi-cart-plus" style="color:#10b981;"></i>
                </div>
            </div>
            <p class="mb-0" style="color:var(--text-muted);font-size:0.8rem;">
                <i class="bi bi-receipt me-1"></i><?= $todayPurchases['count'] ?> orders today
            </p>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p class="stat-label mb-1">Receivables</p>
                    <p class="stat-value"><?= money($pendingReceivables['total']) ?></p>
                </div>
                <div class="stat-icon" style="background:rgba(245,158,11,0.15);">
                    <i class="bi bi-clock-history" style="color:#f59e0b;"></i>
                </div>
            </div>
            <p class="mb-0" style="color:var(--text-muted);font-size:0.8rem;">
                <i class="bi bi-people me-1"></i><?= $pendingReceivables['count'] ?> customers pending
            </p>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p class="stat-label mb-1">Payables</p>
                    <p class="stat-value"><?= money($pendingPayables['total']) ?></p>
                </div>
                <div class="stat-icon" style="background:rgba(239,68,68,0.15);">
                    <i class="bi bi-credit-card" style="color:#ef4444;"></i>
                </div>
            </div>
            <p class="mb-0" style="color:var(--text-muted);font-size:0.8rem;">
                <i class="bi bi-truck me-1"></i><?= $pendingPayables['count'] ?> suppliers pending
            </p>
        </div>
    </div>
</div>

<!-- Charts + Accounts Row -->
<div class="row g-3 mb-4">
    <!-- Sales Chart -->
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Sales - Last 7 Days</span>
                <a href="?page=reports&action=sales" class="btn btn-sm btn-outline-secondary">View Report</a>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Account Balances -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">Account Balances</div>
            <div class="card-body p-0">
                <?php foreach ($accounts as $acc): ?>
                <div class="d-flex justify-content-between align-items-center px-3 py-3" style="border-bottom:1px solid var(--border-color);">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:rgba(99,102,241,0.15);">
                            <i class="bi bi-<?= $acc['type'] === 'cash' ? 'cash' : ($acc['type'] === 'bank' ? 'bank' : 'phone') ?>" style="color:var(--primary);font-size:0.9rem;"></i>
                        </div>
                        <div>
                            <p class="mb-0" style="font-size:0.875rem;font-weight:500;"><?= htmlspecialchars($acc['name']) ?></p>
                            <p class="mb-0 text-muted" style="font-size:0.75rem;"><?= ucfirst($acc['type']) ?></p>
                        </div>
                    </div>
                    <span style="font-weight:600;color:<?= $acc['current_balance'] >= 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                        <?= money($acc['current_balance']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
                <?php if (empty($accounts)): ?>
                <p class="text-muted text-center py-3 mb-0">No accounts found</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock + Recent Transactions -->
<div class="row g-3">
    <!-- Low Stock Alerts -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle text-warning me-2"></i>Low Stock Alerts</span>
                <span class="badge bg-warning text-dark"><?= count($lowStockItems) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($lowStockItems)): ?>
                    <p class="text-muted text-center py-3 mb-0">
                        <i class="bi bi-check-circle text-success me-2"></i>All stock levels OK
                    </p>
                <?php else: ?>
                    <?php foreach ($lowStockItems as $item): ?>
                    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="border-bottom:1px solid var(--border-color);">
                        <div>
                            <p class="mb-0" style="font-size:0.85rem;font-weight:500;"><?= htmlspecialchars($item['name']) ?></p>
                            <p class="mb-0 text-muted" style="font-size:0.75rem;"><?= $item['sku'] ?></p>
                        </div>
                        <span class="badge" style="background:rgba(239,68,68,0.15);color:var(--danger);">
                            <?= $item['qty'] ?> / <?= $item['min_stock'] ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Sales -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Sales</span>
                <a href="?page=sales" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php foreach ($recentSales as $s): ?>
                <div class="d-flex justify-content-between align-items-center px-3 py-2" style="border-bottom:1px solid var(--border-color);">
                    <div>
                        <p class="mb-0" style="font-size:0.85rem;font-weight:500;"><?= $s['invoice_no'] ?></p>
                        <p class="mb-0 text-muted" style="font-size:0.75rem;"><?= htmlspecialchars($s['party_name']) ?></p>
                    </div>
                    <div class="text-end">
                        <p class="mb-0" style="font-size:0.85rem;font-weight:600;"><?= money($s['grand_total']) ?></p>
                        <span class="badge badge-<?= $s['status'] ?>" style="font-size:0.7rem;"><?= ucfirst($s['status']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($recentSales)): ?>
                    <p class="text-muted text-center py-3 mb-0">No sales yet today</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top Items This Month -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Top Items This Month</div>
            <div class="card-body p-0">
                <?php foreach ($topItems as $item): ?>
                <div class="d-flex justify-content-between align-items-center px-3 py-2" style="border-bottom:1px solid var(--border-color);">
                    <div>
                        <p class="mb-0" style="font-size:0.85rem;font-weight:500;"><?= htmlspecialchars($item['name']) ?></p>
                        <p class="mb-0 text-muted" style="font-size:0.75rem;"><?= $item['qty_sold'] ?> units sold</p>
                    </div>
                    <span style="font-size:0.85rem;font-weight:600;color:var(--success);"><?= money($item['revenue']) ?></span>
                </div>
                <?php endforeach; ?>
                <?php if (empty($topItems)): ?>
                    <p class="text-muted text-center py-3 mb-0">No sales this month yet</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
// Prepare chart data
$chartLabels = [];
$chartData   = [];

// Build last 7 days array (fill missing dates with 0)
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-{$i} days"));
    $chartLabels[] = date('d M', strtotime($day));
    $found = false;
    foreach ($salesChart as $sc) {
        if ($sc['day'] === $day) {
            $chartData[] = (float) $sc['total'];
            $found = true;
            break;
        }
    }
    if (!$found) $chartData[] = 0;
}
?>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
            label: 'Sales (<?= APP_CURRENCY ?>)',
            data: <?= json_encode($chartData) ?>,
            backgroundColor: 'rgba(99,102,241,0.4)',
            borderColor: 'rgba(99,102,241,0.9)',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: { 
                grid: { color: 'rgba(51,65,85,0.5)' },
                ticks: { color: '#94a3b8' }
            },
            y: { 
                grid: { color: 'rgba(51,65,85,0.5)' },
                ticks: { color: '#94a3b8' },
                beginAtZero: true
            }
        }
    }
});
</script>
