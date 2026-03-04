<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/IMEI.php';
require_once __DIR__ . '/../models/Item.php';

class IMEIController extends BaseController {
    private IMEI $imeiModel;
    private Item $itemModel;

    public function __construct() {
        parent::__construct();
        $this->imeiModel = new IMEI();
        $this->itemModel = new Item();
    }

    public function index(): void {
        Auth::authorize('inventory', 'view');

        $filters = [
            'search'       => $this->input('search', '', 'get'),
            'status'       => $this->input('status', '', 'get'),
            'warehouse_id' => $this->inputInt('warehouse_id', 0, 'get'),
        ];

        $imeis      = $this->imeiModel->getAll($filters);
        $warehouses = $this->itemModel->getWarehouses();
        $pageTitle  = 'IMEI History';
        $page       = 'imei';

        ob_start();
        include __DIR__ . '/../views/imei/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function detail(): void {
        Auth::authorize('inventory', 'view');
        $imei = $this->input('imei', '', 'get');
        $data = $this->imeiModel->findByIMEI($imei);

        header('Content-Type: application/json');
        echo json_encode($data ?: ['error' => 'Not found']);
    }
}
