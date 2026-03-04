<?php

require_once __DIR__ . '/BaseModel.php';

class Party extends BaseModel {
    protected string $table = 'parties';

    /**
     * UNIFIED BALANCE LOGIC (single account per party):
     *
     * balance = opening_balance
     *         + what they owe us  (sales - sale payments - sale returns)
     *         - what we owe them  (purchases - purchase payments - purchase returns)
     *
     * Positive = they owe us
     * Negative = we owe them (credit)
     */

    // Get all parties of a specific type, scoped to current warehouse
    public function getByType(string $type): array {
        $wid = Auth::warehouseId();

        // Unified balance: sales receivable minus purchase payable
        $balanceSql = "
            p.opening_balance
            + COALESCE((SELECT SUM(balance) FROM sales WHERE party_id = p.id AND status != 'cancelled'),0)
            - COALESCE((SELECT SUM(grand_total) FROM returns WHERE party_id = p.id AND type = 'sale_return' AND status = 'approved'),0)
            - COALESCE((SELECT SUM(balance) FROM purchases WHERE party_id = p.id AND status != 'cancelled'),0)
            + COALESCE((SELECT SUM(grand_total) FROM returns WHERE party_id = p.id AND type = 'purchase_return' AND status = 'approved'),0)
            as balance_due";

        if ($type === 'all') {
            if ($wid) {
                return $this->db->fetchAll(
                    "SELECT p.*, {$balanceSql} FROM parties p WHERE p.is_active = 1 AND p.warehouse_id = ? ORDER BY p.name ASC",
                    [$wid]
                );
            }
            return $this->db->fetchAll("SELECT p.*, {$balanceSql} FROM parties p WHERE p.is_active = 1 ORDER BY p.name ASC");
        }

        if ($wid) {
            return $this->db->fetchAll(
                "SELECT p.*, {$balanceSql} FROM parties p WHERE p.is_active = 1 AND p.warehouse_id = ? AND (p.type = ? OR p.type = 'both') ORDER BY p.name ASC",
                [$wid, $type]
            );
        }
        return $this->db->fetchAll(
            "SELECT p.*, {$balanceSql} FROM parties p WHERE p.is_active = 1 AND (p.type = ? OR p.type = 'both') ORDER BY p.name ASC",
            [$type]
        );
    }

    // Get all parties across all warehouses (admin only - for reports)
    public function getAllForReports(): array {
        return $this->db->fetchAll(
            "SELECT p.*, w.name as warehouse_name FROM parties p
             LEFT JOIN warehouses w ON w.id = p.warehouse_id
             WHERE p.is_active = 1 ORDER BY w.name ASC, p.name ASC"
        );
    }

    // Get party with unified balance
    public function findWithBalance(int $id): array|false {
        return $this->db->fetchOne(
            "SELECT p.*,
                p.opening_balance
                + (SELECT COALESCE(SUM(balance),0) FROM sales WHERE party_id = p.id AND status NOT IN ('cancelled','paid'))
                - (SELECT COALESCE(SUM(grand_total),0) FROM returns WHERE party_id = p.id AND type = 'sale_return' AND status = 'approved')
                - (SELECT COALESCE(SUM(balance),0) FROM purchases WHERE party_id = p.id AND status NOT IN ('cancelled','paid'))
                + (SELECT COALESCE(SUM(grand_total),0) FROM returns WHERE party_id = p.id AND type = 'purchase_return' AND status = 'approved')
                as net_balance,
                (SELECT COALESCE(SUM(balance),0) FROM sales WHERE party_id = p.id AND status NOT IN ('cancelled','paid'))
                - (SELECT COALESCE(SUM(grand_total),0) FROM returns WHERE party_id = p.id AND type = 'sale_return' AND status = 'approved')
                as pending_receivable,
                (SELECT COALESCE(SUM(balance),0) FROM purchases WHERE party_id = p.id AND status NOT IN ('cancelled','paid'))
                - (SELECT COALESCE(SUM(grand_total),0) FROM returns WHERE party_id = p.id AND type = 'purchase_return' AND status = 'approved')
                as pending_payable
             FROM parties p WHERE p.id = ?",
            [$id]
        );
    }

    // Party ledger — ALL transactions in one unified timeline
    public function getLedger(int $partyId, string $fromDate = '', string $toDate = ''): array {
        $params = [$partyId, $partyId, $partyId, $partyId, $partyId];
        $dateFilter = '';

        if ($fromDate) {
            $dateFilter .= " AND date >= ?";
            $params[] = $fromDate;
        }
        if ($toDate) {
            $dateFilter .= " AND date <= ?";
            $params[] = $toDate;
        }

        return $this->db->fetchAll(
            "SELECT 'sale' as type, invoice_no as ref_no, date, grand_total as debit, 0 as credit, balance, status
             FROM sales WHERE party_id = ? AND status != 'cancelled' {$dateFilter}
             UNION ALL
             SELECT 'purchase', invoice_no, date, 0, grand_total, balance, status
             FROM purchases WHERE party_id = ? AND status != 'cancelled' {$dateFilter}
             UNION ALL
             SELECT 'payment', payment_no, date,
                    CASE WHEN payment_type = 'out' THEN amount ELSE 0 END,
                    CASE WHEN payment_type = 'in' THEN amount ELSE 0 END,
                    0, 'paid'
             FROM payments WHERE party_id = ? {$dateFilter}
             UNION ALL
             SELECT 'return', return_no, date,
                    CASE WHEN type = 'purchase_return' THEN grand_total ELSE 0 END,
                    CASE WHEN type = 'sale_return' THEN grand_total ELSE 0 END,
                    0, status
             FROM returns WHERE party_id = ? AND status = 'approved' {$dateFilter}
             UNION ALL
             SELECT 'expense', expense_no, date, amount, 0, 0, 'paid'
             FROM expenses WHERE party_id = ? {$dateFilter}
             ORDER BY date ASC, type",
            $params
        );
    }

    // Next party code: 26001, 26002... (year prefix + sequence)
    public function nextPartyCode(): string {
        $yearPrefix = date('y'); // 26 for 2026, 27 for 2027
        $last = $this->db->fetchOne(
            "SELECT party_code FROM parties WHERE party_code LIKE ? ORDER BY party_code DESC LIMIT 1",
            [$yearPrefix . '%']
        );
        if ($last && $last['party_code']) {
            $seq = (int) substr($last['party_code'], 2); // remove year prefix, get sequence
            $seq++;
        } else {
            $seq = 1;
        }
        return $yearPrefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }

    // Create party with auto-generated party_code
    public function create(array $data): int|false {
        $code = $this->nextPartyCode();
        return $this->db->insert(
            "INSERT INTO parties (party_code, name, type, phone, phone2, email, address, city, country, tax_no, id_card, credit_limit, opening_balance, notes, warehouse_id)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [
                $code,
                $data['name'],
                $data['type'],
                $data['phone'] ?: null,
                $data['phone2'] ?: null,
                $data['email'] ?: null,
                $data['address'] ?: null,
                $data['city'] ?: null,
                $data['country'] ?? 'Kuwait',
                $data['tax_no'] ?: null,
                $data['id_card'] ?: null,
                (float) ($data['credit_limit'] ?? 0),
                (float) ($data['opening_balance'] ?? 0),
                $data['notes'] ?: null,
                Auth::warehouseId() ?: null,
            ]
        );
    }

    // Update party
    public function update(int $id, array $data): int {
        return $this->db->execute(
            "UPDATE parties SET name=?, type=?, phone=?, phone2=?, email=?, address=?,
             city=?, country=?, tax_no=?, id_card=?, credit_limit=?, notes=?, is_active=?
             WHERE id=?",
            [
                $data['name'],
                $data['type'],
                $data['phone'] ?: null,
                $data['phone2'] ?: null,
                $data['email'] ?: null,
                $data['address'] ?: null,
                $data['city'] ?: null,
                $data['country'] ?? 'Kuwait',
                $data['tax_no'] ?: null,
                $data['id_card'] ?: null,
                (float) ($data['credit_limit'] ?? 0),
                $data['notes'] ?: null,
                (int) ($data['is_active'] ?? 1),
                $id,
            ]
        );
    }

    // Search parties (for autocomplete) — unified balance
    public function search(string $query, string $type = 'all'): array {
        $like = "%{$query}%";
        $typeClause = ($type !== 'all') ? "AND (type = '{$type}' OR type = 'both')" : '';

        // Unified: positive = they owe us, negative = we owe them
        return $this->db->fetchAll(
            "SELECT id, name, phone, type, credit_limit, opening_balance, party_code,
                    opening_balance
                  + COALESCE((SELECT SUM(grand_total) FROM sales WHERE party_id = parties.id AND status != 'cancelled'), 0)
                  - COALESCE((SELECT SUM(amount) FROM payments WHERE party_id = parties.id AND ref_type = 'sale'), 0)
                  - COALESCE((SELECT SUM(grand_total) FROM returns WHERE party_id = parties.id AND type = 'sale_return' AND status = 'approved'), 0)
                  - COALESCE((SELECT SUM(grand_total) FROM purchases WHERE party_id = parties.id AND status != 'cancelled'), 0)
                  + COALESCE((SELECT SUM(amount) FROM payments WHERE party_id = parties.id AND ref_type = 'purchase'), 0)
                  + COALESCE((SELECT SUM(grand_total) FROM returns WHERE party_id = parties.id AND type = 'purchase_return' AND status = 'approved'), 0)
                    as balance
             FROM parties
             WHERE is_active = 1 {$typeClause}
               AND (name LIKE ? OR phone LIKE ? OR phone2 LIKE ? OR id_card LIKE ? OR party_code LIKE ?)
             ORDER BY name ASC
             LIMIT 10",
            [$like, $like, $like, $like, $like]
        );
    }
}
