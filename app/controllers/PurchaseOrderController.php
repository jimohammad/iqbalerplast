<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Item.php';
require_once __DIR__ . '/../models/Party.php';

class PurchaseOrderController extends BaseController {

    private Database $db;

    public function __construct() {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    // ─── List all POs ─────────────────────────────────────────────────────────
    public function index(): void {
        Auth::authorize('purchases', 'view');

        $search   = $this->input('search',    '', 'get');
        $status   = $this->input('status',    '', 'get');
        $fromDate = $this->input('from_date', '', 'get');
        $toDate   = $this->input('to_date',   '', 'get');

        $where  = "WHERE 1=1";
        $params = [];

        if (Auth::warehouseId()) {
            $where .= " AND po.warehouse_id = ?";
            $params[] = Auth::warehouseId();
        }
        if ($search) {
            $where .= " AND (po.po_no LIKE ? OR p.name LIKE ? OR po.supplier_ref LIKE ?)";
            $like = "%$search%";
            $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if ($status) {
            $where .= " AND po.status = ?";
            $params[] = $status;
        }
        if ($fromDate) { $where .= " AND po.date >= ?"; $params[] = $fromDate; }
        if ($toDate)   { $where .= " AND po.date <= ?"; $params[] = $toDate;   }

        $orders = $this->db->fetchAll(
            "SELECT po.*, p.name as supplier_name, w.name as warehouse_name
             FROM purchase_orders po
             JOIN parties p ON p.id = po.party_id
             JOIN warehouses w ON w.id = po.warehouse_id
             $where
             ORDER BY po.created_at DESC",
            $params
        );

        $pageTitle = 'Purchase Orders';
        $page      = 'purchaseorders';

        ob_start();
        include __DIR__ . '/../views/purchase_orders/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    // ─── Create form ──────────────────────────────────────────────────────────
    public function create(): void {
        Auth::authorize('purchases', 'add');

        $suppliers  = $this->db->fetchAll(
            "SELECT id, name FROM parties WHERE type IN ('supplier','both') AND is_active = 1 ORDER BY name"
        );
        $warehouses = $this->db->fetchAll("SELECT * FROM warehouses WHERE is_active = 1 ORDER BY name");
        $nextPoNo   = $this->nextPoNo();

        $pageTitle = 'New Purchase Order';
        $page      = 'purchaseorders';

        ob_start();
        include __DIR__ . '/../views/purchase_orders/create.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    // ─── Save PO ──────────────────────────────────────────────────────────────
    public function store(): void {
        Auth::authorize('purchases', 'add');
        if (!$this->isPost()) { $this->redirect('?page=purchaseorders&action=create'); }

        $rawItems = $_POST['items'] ?? [];
        $items    = [];

        $currency     = $this->input('currency') ?: 'AED';
        $exchangeRate = (float)($this->input('exchange_rate') ?: 1);
        if ($exchangeRate <= 0) $exchangeRate = 1;

        foreach ($rawItems as $row) {
            if (empty($row['item_id']) || empty($row['quantity'])) continue;
            $qtyForeign = (float)$row['unit_price'];
            $items[] = [
                'item_id'           => (int)  $row['item_id'],
                'quantity'          => (int)  $row['quantity'],
                'unit_price_foreign'=> (float)$row['unit_price'],
                'unit_price_kwd'    => round((float)$row['unit_price'] * $exchangeRate, 3),
                'total_foreign'     => round((float)$row['unit_price'] * (int)$row['quantity'], 3),
                'total_kwd'         => round((float)$row['unit_price'] * (int)$row['quantity'] * $exchangeRate, 3),
            ];
        }

        if (empty($items)) {
            $this->flash('error', 'Add at least one item.');
            $this->redirect('?page=purchaseorders&action=create');
        }

        $subtotalForeign = array_sum(array_column($items, 'total_foreign'));
        $subtotalKwd     = array_sum(array_column($items, 'total_kwd'));
        $paidForeign     = $this->inputFloat('paid_foreign');
        $paidKwd         = round($paidForeign * $exchangeRate, 3);
        $warehouseId     = $this->inputInt('warehouse_id') ?: Auth::warehouseId();

        $status = $paidForeign >= $subtotalForeign ? 'paid' : 'draft';

        $this->db->beginTransaction();
        try {
            $poId = $this->db->insert(
                "INSERT INTO purchase_orders
                    (po_no, party_id, warehouse_id, date, currency, exchange_rate,
                     subtotal_foreign, subtotal_kwd, paid_foreign, paid_kwd,
                     status, supplier_ref, notes, created_by)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                [
                    $this->nextPoNo(),
                    $this->inputInt('party_id'),
                    $warehouseId,
                    $this->input('date') ?: date('Y-m-d'),
                    $currency,
                    $exchangeRate,
                    $subtotalForeign, $subtotalKwd,
                    $paidForeign, $paidKwd,
                    $status,
                    $this->input('supplier_ref') ?: null,
                    $this->input('notes') ?: null,
                    Auth::id(),
                ]
            );

            foreach ($items as $item) {
                $this->db->insert(
                    "INSERT INTO purchase_order_items
                        (po_id, item_id, quantity, unit_price_foreign, unit_price_kwd, total_foreign, total_kwd)
                     VALUES (?,?,?,?,?,?,?)",
                    [$poId, $item['item_id'], $item['quantity'],
                     $item['unit_price_foreign'], $item['unit_price_kwd'],
                     $item['total_foreign'], $item['total_kwd']]
                );
            }

            $this->db->commit();
            $this->flash('success', 'Purchase Order saved successfully.');
            $this->redirect('?page=purchaseorders&action=show&id=' . $poId);
        } catch (Exception $e) {
            $this->db->rollback();
            $this->flash('error', 'Error saving PO: ' . $e->getMessage());
            $this->redirect('?page=purchaseorders&action=create');
        }
    }

    // ─── Show PO detail ───────────────────────────────────────────────────────
    public function show(): void {
        Auth::authorize('purchases', 'view');

        $id = $this->inputInt('id', 0, 'get');
        $po = $this->db->fetchOne(
            "SELECT po.*, p.name as supplier_name, p.phone as supplier_phone,
                    w.name as warehouse_name, u.name as created_by_name,
                    pur.invoice_no as purchase_invoice_no
             FROM purchase_orders po
             JOIN parties p ON p.id = po.party_id
             JOIN warehouses w ON w.id = po.warehouse_id
             LEFT JOIN users u ON u.id = po.created_by
             LEFT JOIN purchases pur ON pur.id = po.converted_to
             WHERE po.id = ?",
            [$id]
        );

        if (!$po) { $this->flash('error', 'Purchase Order not found.'); $this->redirect('?page=purchaseorders'); }

        $items = $this->db->fetchAll(
            "SELECT poi.*, i.name as item_name, i.sku, i.unit
             FROM purchase_order_items poi
             JOIN items i ON i.id = poi.item_id
             WHERE poi.po_id = ?",
            [$id]
        );

        $pageTitle = 'PO — ' . $po['po_no'];
        $page      = 'purchaseorders';

        ob_start();
        include __DIR__ . '/../views/purchase_orders/show.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    // ─── Mark as paid (goods not yet received) ────────────────────────────────
    public function markPaid(): void {
        Auth::authorize('purchases', 'edit');
        $id = $this->inputInt('id', 0, 'get');
        $po = $this->db->fetchOne("SELECT * FROM purchase_orders WHERE id = ?", [$id]);
        if ($po && $po['status'] === 'draft') {
            $this->db->execute(
                "UPDATE purchase_orders SET status='paid', paid_foreign=subtotal_foreign, paid_kwd=subtotal_kwd WHERE id=?",
                [$id]
            );
            $this->flash('success', 'Purchase Order marked as Paid. Waiting for goods to arrive.');
        }
        $this->redirect('?page=purchaseorders&action=show&id=' . $id);
    }

    // ─── Convert PO to Purchase Invoice ──────────────────────────────────────
    public function convert(): void {
        Auth::authorize('purchases', 'add');
        $id = $this->inputInt('id', 0, 'get');

        $po = $this->db->fetchOne("SELECT * FROM purchase_orders WHERE id = ?", [$id]);
        if (!$po) { $this->flash('error', 'PO not found.'); $this->redirect('?page=purchaseorders'); }

        if ($po['status'] === 'converted') {
            $this->flash('error', 'This PO is already converted to a Purchase Invoice.');
            $this->redirect('?page=purchaseorders&action=show&id=' . $id);
        }
        if (!in_array($po['status'], ['paid','draft'])) {
            $this->flash('error', 'Only paid or draft POs can be converted.');
            $this->redirect('?page=purchaseorders&action=show&id=' . $id);
        }

        $items = $this->db->fetchAll(
            "SELECT poi.*, i.name as item_name, i.has_imei
             FROM purchase_order_items poi
             JOIN items i ON i.id = poi.item_id
             WHERE poi.po_id = ?",
            [$id]
        );

        if (empty($items)) {
            $this->flash('error', 'No items on this PO.');
            $this->redirect('?page=purchaseorders&action=show&id=' . $id);
        }

        $this->db->beginTransaction();
        try {
            // Generate purchase invoice number
            $last      = $this->db->fetchOne("SELECT invoice_no FROM purchases ORDER BY id DESC LIMIT 1");
            $num       = $last ? (int)substr($last['invoice_no'], strlen(PURCHASE_PREFIX)) : 0;
            $invoiceNo = PURCHASE_PREFIX . str_pad($num + 1, 6, '0', STR_PAD_LEFT);

            $subtotal   = (float)$po['subtotal_kwd'];
            $paid       = (float)$po['paid_kwd'];
            $balance    = max(0, $subtotal - $paid);
            $status     = $balance < 0.001 ? 'paid' : 'partial';

            $purchaseId = $this->db->insert(
                "INSERT INTO purchases
                    (invoice_no, party_id, warehouse_id, date, subtotal, discount, tax,
                     grand_total, paid_amount, balance, status,
                     supplier_invoice_no, notes, created_by)
                 VALUES (?,?,?,?,?,0,0,?,?,?,?,?,?,?)",
                [
                    $invoiceNo,
                    $po['party_id'],
                    $po['warehouse_id'],
                    date('Y-m-d'),              // today = date goods received
                    $subtotal, $subtotal,
                    $paid, $balance, $status,
                    $po['supplier_ref'] ?: $po['po_no'],
                    "Converted from PO: {$po['po_no']}. Currency: {$po['currency']} @ rate {$po['exchange_rate']}. " . ($po['notes'] ?: ''),
                    Auth::id(),
                ]
            );

            // Insert purchase items and update stock
            foreach ($items as $item) {
                $lineTotal = round($item['unit_price_kwd'] * $item['quantity'], 3);
                $this->db->insert(
                    "INSERT INTO purchase_items (purchase_id, item_id, quantity, unit_price, total)
                     VALUES (?,?,?,?,?)",
                    [$purchaseId, $item['item_id'], $item['quantity'], $item['unit_price_kwd'], $lineTotal]
                );

                // Add stock
                $this->db->execute(
                    "INSERT INTO stock (item_id, warehouse_id, quantity)
                     VALUES (?,?,?)
                     ON DUPLICATE KEY UPDATE quantity = quantity + ?",
                    [$item['item_id'], $po['warehouse_id'], $item['quantity'], $item['quantity']]
                );

                // Update item purchase price with KWD price
                $this->db->execute(
                    "UPDATE items SET purchase_price = ? WHERE id = ?",
                    [$item['unit_price_kwd'], $item['item_id']]
                );
            }

            // Update PO status
            $this->db->execute(
                "UPDATE purchase_orders SET status='converted', converted_to=? WHERE id=?",
                [$purchaseId, $id]
            );

            $this->db->commit();
            $this->flash('success', "Converted to Purchase Invoice {$invoiceNo}. Stock updated.");
            $this->redirect('?page=purchases&action=show&id=' . $purchaseId);
        } catch (Exception $e) {
            $this->db->rollback();
            $this->flash('error', 'Conversion failed: ' . $e->getMessage());
            $this->redirect('?page=purchaseorders&action=show&id=' . $id);
        }
    }

    // ─── Cancel PO ────────────────────────────────────────────────────────────
    public function cancel(): void {
        Auth::authorize('purchases', 'delete');
        $id = $this->inputInt('id', 0, 'get');
        $po = $this->db->fetchOne("SELECT * FROM purchase_orders WHERE id = ?", [$id]);
        if ($po && $po['status'] !== 'converted') {
            $this->db->execute("UPDATE purchase_orders SET status='cancelled' WHERE id=?", [$id]);
            $this->flash('success', 'Purchase Order cancelled.');
        }
        $this->redirect('?page=purchaseorders');
    }

    // ─── AJAX item search ─────────────────────────────────────────────────────
    public function searchItems(): void {
        header('Content-Type: application/json');
        $q    = trim($this->input('q', '', 'get'));
        $whId = $this->inputInt('warehouse_id', 0, 'get');
        if (strlen($q) < 1) { echo json_encode([]); return; }

        $like  = "%$q%";
        $items = $this->db->fetchAll(
            "SELECT i.id, i.name, i.sku, i.purchase_price, i.unit,
                    COALESCE(s.quantity, 0) as stock
             FROM items i
             LEFT JOIN stock s ON s.item_id = i.id AND s.warehouse_id = ?
             WHERE i.is_active = 1 AND (i.name LIKE ? OR i.sku LIKE ?)
             ORDER BY i.name ASC LIMIT 15",
            [$whId, $like, $like]
        );
        echo json_encode($items);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────
    private function nextPoNo(): string {
        $last = $this->db->fetchOne("SELECT po_no FROM purchase_orders ORDER BY id DESC LIMIT 1");
        $num  = $last ? (int)substr($last['po_no'], 3) : 0;  // PO-000001
        return 'PO-' . str_pad($num + 1, 6, '0', STR_PAD_LEFT);
    }
}
