<?php

require_once __DIR__ . '/BaseController.php';

class LandedCostController extends BaseController {
    public function index(): void {
        Auth::authorize('purchases', 'view');
        $db      = Database::getInstance();
        $costs   = $db->fetchAll(
            "SELECT lc.*, p.invoice_no, par.name as supplier_name
             FROM landed_costs lc
             JOIN purchases p ON p.id = lc.purchase_id
             JOIN parties par ON par.id = p.party_id
             ORDER BY lc.created_at DESC"
        );
        $pageTitle = 'Landed Costs';
        $page      = 'landedcost';

        ob_start();
        include __DIR__ . '/../views/purchases/landed_cost.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }
}
