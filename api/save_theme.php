<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    if (in_array($theme, ['spring', 'autumn', 'winter'])) {
        $pdo = getDBConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'active_template'");
            $stmt->execute([$theme]);
        }
        echo json_encode(['success' => true]);
        exit;
    }
}
echo json_encode(['success' => false]);