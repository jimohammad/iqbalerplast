<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Expense.php';

class ExpenseController extends BaseController {
    private Expense $expenseModel;

    public function __construct() {
        parent::__construct();
        $this->expenseModel = new Expense();
    }

    public function index(): void {
        Auth::authorize('expenses', 'view');
        $filters = [
            'search'      => $this->input('search', '', 'get'),
            'category_id' => $this->inputInt('category_id', 0, 'get'),
            'from_date'   => $this->input('from_date', date('Y-m-01'), 'get'),
            'to_date'     => $this->input('to_date', date('Y-m-d'), 'get'),
        ];
        $expenses   = $this->expenseModel->getAll($filters);
        $categories = $this->expenseModel->getCategories();
        $summary    = $this->expenseModel->getSummaryByCategory($filters['from_date'], $filters['to_date']);
        $totalAmt   = array_sum(array_column($expenses, 'amount'));
        $db         = Database::getInstance();
        $accounts   = $db->fetchAll("SELECT * FROM accounts WHERE is_active = 1");
        $pageTitle  = 'Expenses';
        $page       = 'expenses';

        ob_start();
        include __DIR__ . '/../views/expenses/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function store(): void {
        Auth::authorize('expenses', 'add');
        if (!$this->isPost()) { $this->redirect('?page=expenses'); }

        $id = $this->expenseModel->create([
            'category_id' => $this->inputInt('category_id'),
            'account_id'  => $this->inputInt('account_id'),
            'amount'      => $this->inputFloat('amount'),
            'date'        => $this->input('date'),
            'description' => $this->input('description'),
        ]);

        if ($id) {
            $this->logActivity('create_expense', 'expenses', (int)$id);
            $this->flash('success', 'Expense recorded.');
        } else {
            $this->flash('error', 'Failed to save expense.');
        }
        $this->redirect('?page=expenses');
    }

    public function delete(): void {
        Auth::authorize('expenses', 'delete');
        $id = $this->inputInt('id', 0, 'get');
        $this->expenseModel->delete($id);
        $this->logActivity('delete_expense', 'expenses', $id);
        $this->flash('success', 'Expense deleted.');
        $this->redirect('?page=expenses');
    }
}
