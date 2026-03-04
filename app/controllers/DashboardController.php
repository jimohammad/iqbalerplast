<?php

require_once __DIR__ . '/BaseController.php';

class DashboardController extends BaseController {

    public function index(): void {
        Auth::authorize('dashboard', 'view');

        $db = Database::getInstance();

        // Cache key based on user + date
        $cacheKey  = 'dash_' . Auth::id() . '_' . date('Ymd_H');
        $cacheFile = sys_get_temp_dir() . '/' . $cacheKey . '.cache';
        $cacheLife = 300; // 5 minutes

        $cached = null;
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheLife) {
            $cached = unserialize(file_get_contents($cacheFile));
        }

        if ($cached) {
            extract($cached);
        } else {
            // Single query for today's totals (sales + purchases + expenses)
            $todaySales = $db->fetchOne(
                "SELECT COALESCE(SUM(grand_total),0) as total, COUNT(*) as count
                 FROM sales WHERE date = CURDATE() AND status != 'cancelled'"
            );
            $todayPurchases = $db->fetchOne(
                "SELECT COALESCE(SUM(grand_total),0) as total, COUNT(*) as count
                 FROM purchases WHERE date = CURDATE() AND status != 'cancelled'"
            );
            $todayExpenses = $db->fetchOne(
                "SELECT COALESCE(SUM(amount),0) as total FROM expenses WHERE date = CURDATE()"
            );

            // Pending balances — single query each
            $pendingReceivables = $db->fetchOne(
                "SELECT COALESCE(SUM(balance),0) as total, COUNT(*) as count
                 FROM sales WHERE balance > 0 AND status NOT IN ('cancelled','paid')"
            );
            $pendingPayables = $db->fetchOne(
                "SELECT COALESCE(SUM(balance),0) as total, COUNT(*) as count
                 FROM purchases WHERE balance > 0 AND status NOT IN ('cancelled','paid')"
            );

            // Low stock — uses index on is_active + stock
            $lowStockItems = $db->fetchAll(
                "SELECT i.name, i.sku, COALESCE(SUM(s.quantity),0) as qty, i.min_stock
                 FROM items i
                 LEFT JOIN stock s ON s.item_id = i.id
                 WHERE i.is_active = 1
                 GROUP BY i.id, i.name, i.sku, i.min_stock
                 HAVING qty <= i.min_stock AND i.min_stock > 0
                 ORDER BY qty ASC LIMIT 10"
            );

            // Recent sales — only columns needed
            $recentSales = $db->fetchAll(
                "SELECT s.invoice_no, p.name as party_name, s.grand_total, s.status, s.date
                 FROM sales s
                 JOIN parties p ON p.id = s.party_id
                 ORDER BY s.id DESC LIMIT 5"
            );

            // Accounts
            $accounts = $db->fetchAll(
                "SELECT name, type, current_balance FROM accounts WHERE is_active = 1"
            );

            // Sales chart — last 7 days
            $salesChart = $db->fetchAll(
                "SELECT DATE(date) as day, COALESCE(SUM(grand_total),0) as total
                 FROM sales
                 WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND status != 'cancelled'
                 GROUP BY DATE(date) ORDER BY day ASC"
            );

            // Top items this month
            $topItems = $db->fetchAll(
                "SELECT i.name, SUM(si.quantity) as qty_sold, SUM(si.total) as revenue
                 FROM sale_items si
                 JOIN items i ON i.id = si.item_id
                 JOIN sales s ON s.id = si.sale_id
                 WHERE s.date >= DATE_FORMAT(CURDATE(),'%Y-%m-01') AND s.status != 'cancelled'
                 GROUP BY si.item_id, i.name
                 ORDER BY qty_sold DESC LIMIT 5"
            );

            // Cache results
            $toCache = compact(
                'todaySales','todayPurchases','todayExpenses',
                'pendingReceivables','pendingPayables','lowStockItems',
                'recentSales','accounts','salesChart','topItems'
            );
            @file_put_contents($cacheFile, serialize($toCache));
        }

        ob_start();
        include __DIR__ . '/../views/dashboard/index.php';
        $content = ob_get_clean();

        $pageTitle = 'Dashboard';
        $page      = 'dashboard';
        include __DIR__ . '/../views/layout.php';
    }

    // Global Search - returns JSON
    public function search(): void {
        header('Content-Type: application/json');

        $q = trim($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            echo json_encode(['results' => []]);
            return;
        }

        $db      = Database::getInstance();
        $like    = "%{$q}%";
        $results = [];

        // Search invoices (sales)
        $sales = $db->fetchAll(
            "SELECT invoice_no, grand_total, status FROM sales 
             WHERE invoice_no LIKE ? OR notes LIKE ? LIMIT 3",
            [$like, $like]
        );
        foreach ($sales as $s) {
            $results[] = [
                'type'  => 'Sale',
                'label' => $s['invoice_no'],
                'sub'   => APP_CURRENCY . ' ' . number_format($s['grand_total'], DECIMAL_PLACES),
                'url'   => '?page=sales&action=detail&id=' . urlencode($s['invoice_no']),
            ];
        }

        // Search purchases
        $purchases = $db->fetchAll(
            "SELECT invoice_no, grand_total, status FROM purchases 
             WHERE invoice_no LIKE ? LIMIT 3",
            [$like]
        );
        foreach ($purchases as $p) {
            $results[] = [
                'type'  => 'Purchase',
                'label' => $p['invoice_no'],
                'sub'   => APP_CURRENCY . ' ' . number_format($p['grand_total'], DECIMAL_PLACES),
                'url'   => '?page=purchases&action=detail&id=' . urlencode($p['invoice_no']),
            ];
        }

        // Search IMEI
        $imeis = $db->fetchAll(
            "SELECT ir.imei, i.name as item_name, ir.status 
             FROM imei_records ir
             JOIN items i ON i.id = ir.item_id
             WHERE ir.imei LIKE ? OR ir.imei2 LIKE ? LIMIT 3",
            [$like, $like]
        );
        foreach ($imeis as $im) {
            $results[] = [
                'type'  => 'IMEI',
                'label' => $im['imei'],
                'sub'   => $im['item_name'] . ' · ' . $im['status'],
                'url'   => '?page=imei&action=detail&imei=' . urlencode($im['imei']),
            ];
        }

        // Search parties
        $parties = $db->fetchAll(
            "SELECT id, name, phone, type FROM parties 
             WHERE name LIKE ? OR phone LIKE ? LIMIT 3",
            [$like, $like]
        );
        foreach ($parties as $pa) {
            $results[] = [
                'type'  => ucfirst($pa['type']),
                'label' => $pa['name'],
                'sub'   => $pa['phone'],
                'url'   => '?page=parties&action=detail&id=' . $pa['id'],
            ];
        }

        echo json_encode(['results' => $results]);
    }
}
