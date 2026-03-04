<?php

require_once __DIR__ . '/BaseController.php';

class DiscountController extends BaseController {
    public function index(): void {
        Auth::authorize('settings', 'view');
        $db        = Database::getInstance();
        $discounts = $db->fetchAll("SELECT * FROM discounts WHERE is_active = 1 ORDER BY name");
        $pageTitle = 'Discounts';
        $page      = 'discounts';

        ob_start();
        include __DIR__ . '/../views/settings/discounts.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }

    public function store(): void {
        Auth::authorize('settings', 'add');
        if (!$this->isPost()) { $this->redirect('?page=discounts'); }

        $db = Database::getInstance();
        $db->insert(
            "INSERT INTO discounts (name, type, value, applies_to, start_date, end_date, is_active) VALUES (?,?,?,?,?,?,1)",
            [
                $this->input('name'),
                $this->input('type'),
                $this->inputFloat('value'),
                $this->input('applies_to'),
                $this->input('start_date') ?: null,
                $this->input('end_date')   ?: null,
            ]
        );

        $this->flash('success', 'Discount created.');
        $this->redirect('?page=discounts');
    }

    public function delete(): void {
        Auth::authorize('settings', 'delete');
        $id = $this->inputInt('id', 0, 'get');
        Database::getInstance()->execute("UPDATE discounts SET is_active = 0 WHERE id = ?", [$id]);
        $this->flash('success', 'Discount removed.');
        $this->redirect('?page=discounts');
    }
}
