<?php

/**
 * API Endpoint: Sales
 * GET  /api/?endpoint=sales           → list
 * GET  /api/?endpoint=sales&id=5      → single sale with items
 * POST /api/?endpoint=sales           → create sale
 */

$db = Database::getInstance();

switch ($method) {
    case 'GET':
        if (!hasPermission($keyPermissions, 'sales', 'read')) {
            apiError(403, 'No permission to read sales.');
        }

        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            $sale = $db->fetchOne(
                "SELECT s.*, p.name as party_name, p.phone as party_phone
                 FROM sales s
                 JOIN parties p ON p.id = s.party_id
                 WHERE s.id = ?",
                [$id]
            );
            if (!$sale) apiError(404, 'Sale not found.');

            // Get sale items
            $items = $db->fetchAll(
                "SELECT si.*, i.name as item_name, i.sku,
                        GROUP_CONCAT(ir.imei SEPARATOR ', ') as imeis
                 FROM sale_items si
                 JOIN items i ON i.id = si.item_id
                 LEFT JOIN sale_item_imei sii ON sii.sale_item_id = si.id
                 LEFT JOIN imei_records ir ON ir.id = sii.imei_id
                 WHERE si.sale_id = ?
                 GROUP BY si.id",
                [$id]
            );

            $sale['items'] = $items;
            apiSuccess(['sale' => $sale]);
        }

        // List
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = min(100, (int) ($_GET['per_page'] ?? 25));
        $offset  = ($page - 1) * $perPage;
        $params  = [];
        $where   = "WHERE 1=1";

        if (!empty($_GET['party_id'])) {
            $where .= " AND s.party_id = ?";
            $params[] = (int) $_GET['party_id'];
        }
        if (!empty($_GET['from_date'])) {
            $where .= " AND s.date >= ?";
            $params[] = $_GET['from_date'];
        }
        if (!empty($_GET['to_date'])) {
            $where .= " AND s.date <= ?";
            $params[] = $_GET['to_date'];
        }
        if (!empty($_GET['status'])) {
            $where .= " AND s.status = ?";
            $params[] = $_GET['status'];
        }

        $total = $db->fetchOne("SELECT COUNT(*) as c FROM sales s {$where}", $params)['c'];
        $sales = $db->fetchAll(
            "SELECT s.id, s.invoice_no, p.name as party, s.date, s.grand_total, s.paid_amount, s.balance, s.status
             FROM sales s
             JOIN parties p ON p.id = s.party_id
             {$where}
             ORDER BY s.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        apiSuccess([
            'sales'     => $sales,
            'total'     => (int) $total,
            'page'      => $page,
            'per_page'  => $perPage,
            'last_page' => (int) ceil($total / $perPage),
        ]);
        break;

    case 'POST':
        if (!hasPermission($keyPermissions, 'sales', 'write')) {
            apiError(403, 'No permission to create sales.');
        }

        $data = getInput();

        // Basic validation
        if (empty($data['party_id']))    apiError(422, 'party_id is required.');
        if (empty($data['warehouse_id'])) apiError(422, 'warehouse_id is required.');
        if (empty($data['items']))       apiError(422, 'items array is required.');

        $db->beginTransaction();
        try {
            // Generate invoice number
            $lastSale  = $db->fetchOne("SELECT invoice_no FROM sales ORDER BY id DESC LIMIT 1");
            $lastNum   = $lastSale ? (int) substr($lastSale['invoice_no'], strlen(SALE_PREFIX)) : 0;
            $invoiceNo = SALE_PREFIX . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);

            $subtotal = 0;
            $discount = (float) ($data['discount'] ?? 0);

            foreach ($data['items'] as $item) {
                $subtotal += (float)$item['unit_price'] * (int)$item['quantity'];
            }

            $grandTotal = $subtotal - $discount;
            $paid       = (float) ($data['paid_amount'] ?? 0);
            $balance    = $grandTotal - $paid;
            $status     = $balance <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'confirmed');

            // Insert sale
            $saleId = $db->insert(
                "INSERT INTO sales (invoice_no, party_id, warehouse_id, date, subtotal, discount, grand_total, paid_amount, balance, status, notes)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                [
                    $invoiceNo,
                    $data['party_id'],
                    $data['warehouse_id'],
                    $data['date'] ?? date('Y-m-d'),
                    $subtotal,
                    $discount,
                    $grandTotal,
                    $paid,
                    $balance,
                    $status,
                    $data['notes'] ?? null
                ]
            );

            // Insert items + update stock
            foreach ($data['items'] as $item) {
                $itemTotal = (float)$item['unit_price'] * (int)$item['quantity'];
                $saleItemId = $db->insert(
                    "INSERT INTO sale_items (sale_id, item_id, quantity, unit_price, discount, total)
                     VALUES (?,?,?,?,?,?)",
                    [$saleId, $item['item_id'], $item['quantity'], $item['unit_price'], $item['discount'] ?? 0, $itemTotal]
                );

                // Deduct from stock
                $db->execute(
                    "UPDATE stock SET quantity = quantity - ? WHERE item_id = ? AND warehouse_id = ?",
                    [$item['quantity'], $item['item_id'], $data['warehouse_id']]
                );

                // Attach IMEIs if provided
                if (!empty($item['imeis'])) {
                    foreach ($item['imeis'] as $imei) {
                        $imeiRow = $db->fetchOne("SELECT id FROM imei_records WHERE imei = ?", [$imei]);
                        if ($imeiRow) {
                            $db->insert("INSERT INTO sale_item_imei (sale_item_id, imei_id) VALUES (?,?)", [$saleItemId, $imeiRow['id']]);
                            $db->execute("UPDATE imei_records SET status = 'sold', sale_id = ? WHERE id = ?", [$saleId, $imeiRow['id']]);
                        }
                    }
                }
            }

            // Record payment if amount provided
            if ($paid > 0) {
                $lastPay  = $db->fetchOne("SELECT payment_no FROM payments ORDER BY id DESC LIMIT 1");
                $payNum   = $lastPay ? (int) substr($lastPay['payment_no'], 4) : 0;
                $payNo    = 'PAY-' . str_pad($payNum + 1, 6, '0', STR_PAD_LEFT);

                $db->insert(
                    "INSERT INTO payments (payment_no, ref_type, ref_id, party_id, account_id, amount, date)
                     VALUES (?,?,?,?,?,?,?)",
                    [$payNo, 'sale', $saleId, $data['party_id'], $data['account_id'] ?? 1, $paid, $data['date'] ?? date('Y-m-d')]
                );
            }

            $db->commit();
            apiSuccess(['message' => 'Sale created.', 'id' => (int)$saleId, 'invoice_no' => $invoiceNo], 201);

        } catch (Exception $e) {
            $db->rollback();
            error_log("API Sale Error: " . $e->getMessage());
            apiError(500, 'Failed to create sale. Please try again.');
        }
        break;

    default:
        apiError(405, 'Method not allowed.');
}
