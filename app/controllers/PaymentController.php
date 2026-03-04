<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Party.php';

class PaymentController extends BaseController {
    private Payment $paymentModel;
    private Party   $partyModel;

    public function __construct() {
        parent::__construct();
        $this->paymentModel = new Payment();
        $this->partyModel   = new Party();
    }

    public function index(): void {
        Auth::authorize('payments', 'view');

        $filters = [
            'search'    => $this->input('search', '', 'get'),
            'ref_type'  => $this->input('ref_type', '', 'get'),
            'from_date' => $this->input('from_date', date('Y-m-01'), 'get'),
            'to_date'   => $this->input('to_date', date('Y-m-d'), 'get'),
        ];

        $payments  = $this->paymentModel->getAll($filters);
        $summary   = $this->paymentModel->getSummary($filters['from_date'], $filters['to_date']);
        $pageTitle = 'Payments';
        $page      = 'payments';

        ob_start();
        include __DIR__ . '/../views/payments/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function create(): void {
        Auth::authorize('payments', 'add');

        $db      = Database::getInstance();
        $parties = $this->partyModel->getByType('all');
        $accounts = $db->fetchAll("SELECT * FROM accounts WHERE is_active = 1");

        // Pre-fill from ref
        $refType = $this->input('ref_type', 'sale', 'get');
        $refId   = $this->inputInt('ref_id', 0, 'get');
        $refData = null;

        if ($refId) {
            $table   = $refType === 'sale' ? 'sales' : 'purchases';
            $refData = $db->fetchOne(
                "SELECT t.*, p.name as party_name FROM {$table} t
                 JOIN parties p ON p.id = t.party_id
                 WHERE t.id = ?",
                [$refId]
            );
        }

        $pageTitle = 'New Payment';
        $page      = 'payments';
        $nextPayNo = $this->paymentModel->nextPaymentNo();

        ob_start();
        include __DIR__ . '/../views/payments/create.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function store(): void {
        Auth::authorize('payments', 'add');

        if (!$this->isPost()) {
            $this->redirect('?page=payments&action=create');
        }

        $errors = $this->validate([
            'party_id'   => 'required',
            'account_id' => 'required',
            'amount'     => 'required',
            'date'       => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('error', implode(' ', $errors));
            $this->redirect('?page=payments&action=create');
        }

        $id = $this->paymentModel->createStandalone([
            'party_id'       => $this->inputInt('party_id'),
            'phone_no'       => $this->input('phone_no'),
            'payment_type'   => $this->input('payment_type') ?: 'in',
            'account_id'     => $this->inputInt('account_id'),
            'ref_type'       => $this->input('ref_type') ?: 'sale',
            'ref_id'         => $this->inputInt('ref_id'),
            'amount'         => $this->inputFloat('amount'),
            'payment_method' => $this->input('payment_method'),
            'cheque_no'      => $this->input('cheque_no'),
            'date'           => $this->input('date'),
            'notes'          => $this->input('notes'),
        ]);

        // Second split payment if amount2 > 0
        $amount2 = $this->inputFloat('amount2');
        $id2 = null;
        if ($amount2 > 0) {
            $id2 = $this->paymentModel->createStandalone([
                'party_id'       => $this->inputInt('party_id'),
                'phone_no'       => $this->input('phone_no'),
                'payment_type'   => $this->input('payment_type') ?: 'in',
                'account_id'     => $this->inputInt('account_id2'),
                'ref_type'       => $this->input('ref_type') ?: 'sale',
                'ref_id'         => $this->inputInt('ref_id'),
                'amount'         => $amount2,
                'payment_method' => $this->input('payment_method2'),
                'cheque_no'      => '',
                'date'           => $this->input('date'),
                'notes'          => $this->input('notes') ? $this->input('notes') . ' (Split 2)' : 'Split payment 2',
            ]);
            if ($id2) $this->logActivity('create_payment', 'payments', (int)$id2);
        }

        if ($id) {
            $this->logActivity('create_payment', 'payments', (int)$id);
            $printMode = $this->input('print_mode') === '1';
            if ($printMode) {
                $this->redirect("?page=payments&action=print&id={$id}");
            }
            $this->flash('success', 'Payment recorded successfully.');
        } else {
            $this->flash('error', 'Failed to save payment.');
        }

        $this->redirect('?page=payments');
    }

    public function print(): void {
        Auth::authorize('payments', 'view');
        $id      = $this->inputInt('id', 0, 'get');
        $payment = $this->paymentModel->findFull($id);
        if (!$payment) die('Payment not found.');

        $db       = Database::getInstance();
        $settings = [];
        $rows     = $db->fetchAll("SELECT key_name, value FROM settings");
        foreach ($rows as $r) $settings[$r['key_name']] = $r['value'];

        include __DIR__ . '/../views/payments/print.php';
    }

    public function detail(): void {
        Auth::authorize('payments', 'view');
        $id      = $this->inputInt('id', 0, 'get');
        $payment = $this->paymentModel->findFull($id);

        if (!$payment) {
            $this->flash('error', 'Payment not found.');
            $this->redirect('?page=payments');
        }

        $pageTitle = 'Payment: ' . $payment['payment_no'];
        $page      = 'payments';

        ob_start();
        include __DIR__ . '/../views/payments/view.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }
}
