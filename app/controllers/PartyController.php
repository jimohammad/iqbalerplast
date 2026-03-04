<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Party.php';

class PartyController extends BaseController {
    private Party $partyModel;

    public function __construct() {
        parent::__construct();
        $this->partyModel = new Party();
    }

    public function index(): void {
        Auth::authorize('settings', 'view');
        $type      = $this->input('type', 'all', 'get');
        $parties   = $this->partyModel->getByType($type);
        $pageTitle = 'Party Master';
        $page      = 'parties';

        ob_start();
        include __DIR__ . '/../views/parties/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function create(): void {
        Auth::authorize('settings', 'add');
        $nextCode  = $this->partyModel->nextPartyCode();
        $pageTitle = 'New Party';
        $page      = 'parties';

        ob_start();
        include __DIR__ . '/../views/parties/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function store(): void {
        Auth::authorize('settings', 'add');
        if (!$this->isPost()) { $this->redirect('?page=parties&action=create'); }

        $errors = $this->validate(['name' => 'required', 'type' => 'required']);
        if (!empty($errors)) { $this->flash('error', implode(' ', $errors)); $this->redirect('?page=parties&action=create'); }

        $id = $this->partyModel->create([
            'name'            => $this->input('name'),
            'type'            => $this->input('type'),
            'phone'           => $this->input('phone'),
            'phone2'          => $this->input('phone2'),
            'email'           => $this->input('email'),
            'address'         => $this->input('address'),
            'city'            => $this->input('city'),
            'country'         => $this->input('country'),
            'tax_no'          => $this->input('tax_no'),
            'id_card'         => $this->input('id_card'),
            'credit_limit'    => $this->inputFloat('credit_limit'),
            'opening_balance' => $this->inputFloat('opening_balance'),
            'notes'           => $this->input('notes'),
        ]);

        if ($id) { $this->flash('success', 'Party added.'); } else { $this->flash('error', 'Failed.'); }
        $this->redirect('?page=parties');
    }

    public function edit(): void {
        Auth::authorize('settings', 'edit');
        $id    = $this->inputInt('id', 0, 'get');
        $party = $this->partyModel->find($id);
        if (!$party) { $this->flash('error', 'Party not found.'); $this->redirect('?page=parties'); }

        $editMode  = true;
        $pageTitle = 'Edit Party';
        $page      = 'parties';

        ob_start();
        include __DIR__ . '/../views/parties/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function update(): void {
        Auth::authorize('settings', 'edit');
        if (!$this->isPost()) { $this->redirect('?page=parties'); }

        $id = $this->inputInt('id');
        $this->partyModel->update($id, [
            'name'            => $this->input('name'),
            'type'            => $this->input('type'),
            'phone'           => $this->input('phone'),
            'phone2'          => $this->input('phone2'),
            'email'           => $this->input('email'),
            'address'         => $this->input('address'),
            'city'            => $this->input('city'),
            'country'         => $this->input('country'),
            'tax_no'          => $this->input('tax_no'),
            'id_card'         => $this->input('id_card'),
            'credit_limit'    => $this->inputFloat('credit_limit'),
            'opening_balance' => $this->inputFloat('opening_balance'),
            'notes'           => $this->input('notes'),
            'is_active'       => $this->inputInt('is_active'),
        ]);

        $this->flash('success', 'Party updated.');
        $this->redirect('?page=parties');
    }

    public function detail(): void {
        Auth::authorize('settings', 'view');
        $id    = $this->inputInt('id', 0, 'get');
        $party = $this->partyModel->findWithBalance($id);
        if (!$party) { $this->flash('error', 'Party not found.'); $this->redirect('?page=parties'); }

        $ledger    = $this->partyModel->getLedger($id);
        $pageTitle = $party['name'];
        $page      = 'parties';

        ob_start();
        include __DIR__ . '/../views/parties/view.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function agentStatement(): void {
        Auth::authorize('sales', 'view');

        $id    = $this->inputInt('id', 0, 'get');
        $db    = Database::getInstance();
        $party = $db->fetchOne("SELECT * FROM parties WHERE id = ?", [$id]);

        if (!$party) {
            $this->flash('error', 'Agent not found.');
            $this->redirect('?page=parties');
        }

        // All invoices for this agent — all time
        $invoices = $db->fetchAll(
            "SELECT s.id, s.invoice_no, s.date, s.grand_total, s.paid_amount, s.balance, s.status,
                    w.name as warehouse_name,
                    COUNT(si.id) as item_count,
                    SUM(si.quantity) as total_qty
             FROM sales s
             LEFT JOIN warehouses w ON w.id = s.warehouse_id
             LEFT JOIN sale_items si ON si.sale_id = s.id
             WHERE s.party_id = ? AND s.status != 'cancelled'
             GROUP BY s.id
             ORDER BY s.date ASC, s.id ASC",
            [$id]
        );

        // All payments for this agent
        $payments = $db->fetchAll(
            "SELECT py.*, a.name as account_name
             FROM payments py
             LEFT JOIN accounts a ON a.id = py.account_id
             WHERE py.party_id = ? AND py.payment_type = 'in'
             ORDER BY py.date ASC, py.id ASC",
            [$id]
        );

        // Current IMEIs with this agent (dispatched but not returned/sold-final)
        $imeis = $db->fetchAll(
            "SELECT ir.imei, ir.status, ir.updated_at,
                    i.name as item_name, i.sku,
                    s.invoice_no, s.date as dispatch_date,
                    DATEDIFF(CURDATE(), s.date) as days_out
             FROM imei_records ir
             JOIN items i ON i.id = ir.item_id
             LEFT JOIN sales s ON s.id = ir.sale_id
             WHERE s.party_id = ? AND ir.status = 'sold' AND s.status != 'cancelled'
             ORDER BY s.date ASC",
            [$id]
        );

        // Summary numbers
        $totalDispatched  = array_sum(array_column($invoices, 'grand_total'));
        $totalPaid        = array_sum(array_column($payments, 'amount'));
        $totalOutstanding = array_sum(array_column($invoices, 'balance'));
        $totalIMEIsOut    = count($imeis);

        // Outstanding invoices only
        $unpaidInvoices = array_filter($invoices, fn($inv) => $inv['status'] !== 'paid');

        $pageTitle = 'Agent Statement: ' . $party['name'];
        $page      = 'parties';

        ob_start();
        include __DIR__ . '/../views/parties/agent_statement.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }
}
