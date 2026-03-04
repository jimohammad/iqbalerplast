<?php

require_once __DIR__ . '/BaseController.php';

class SettingsController extends BaseController {
    public function index(): void {
        Auth::authorize('settings', 'view');
        $db       = Database::getInstance();
        $settings = [];
        $rows     = $db->fetchAll("SELECT key_name, value FROM settings");
        foreach ($rows as $r) { $settings[$r['key_name']] = $r['value']; }

        if ($this->isPost()) {
            foreach ($_POST['settings'] ?? [] as $key => $val) {
                $db->execute(
                    "INSERT INTO settings (key_name, value) VALUES (?,?)
                     ON DUPLICATE KEY UPDATE value = ?",
                    [htmlspecialchars($key), trim($val), trim($val)]
                );
            }
            $this->flash('success', 'Settings saved.');
            $this->redirect('?page=settings');
        }

        $accounts   = $db->fetchAll("SELECT * FROM accounts WHERE is_active = 1");
        $warehouses = $db->fetchAll("SELECT * FROM warehouses WHERE is_active = 1");
        $pageTitle  = 'Settings';
        $page       = 'settings';

        ob_start();
        include __DIR__ . '/../views/settings/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout.php';
    }
}
