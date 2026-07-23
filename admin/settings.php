<?php
$pageTitle = 'Site Settings';

// Start session and load required files before header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $keys = ['site_name', 'site_description', 'site_keywords', 'admin_email', 'items_per_page', 'shipping_fee', 'free_shipping_min', 'tax_rate'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            $stmt = $pdo->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$_POST[$key], $key]);
        }
    }
    $msg = 'Settings updated successfully!';
}

$settings = getSiteSettings();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <div class="admin-sidebar"><?php include 'sidebar.php'; ?></div>
    <div class="admin-content">
        <h2>Site Settings</h2>
        <?php if (isset($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
        <div class="card" style="padding: 30px; max-width: 600px;">
            <form method="POST" action="settings.php">
                <div class="form-group"><label>Site Name</label><input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>"></div>
                <div class="form-group"><label>Site Description</label><textarea name="site_description" class="form-control"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea></div>
                <div class="form-group"><label>Keywords</label><input type="text" name="site_keywords" class="form-control" value="<?php echo htmlspecialchars($settings['site_keywords'] ?? ''); ?>"></div>
                <div class="form-group"><label>Admin Email</label><input type="email" name="admin_email" class="form-control" value="<?php echo htmlspecialchars($settings['admin_email'] ?? ''); ?>"></div>
                <div class="form-row">
                    <div class="form-group"><label>Items Per Page</label><input type="number" name="items_per_page" class="form-control" value="<?php echo $settings['items_per_page'] ?? 12; ?>"></div>
                    <div class="form-group"><label>Shipping Fee ($)</label><input type="number" step="0.01" name="shipping_fee" class="form-control" value="<?php echo $settings['shipping_fee'] ?? 5.99; ?>"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Free Shipping Min ($)</label><input type="number" step="0.01" name="free_shipping_min" class="form-control" value="<?php echo $settings['free_shipping_min'] ?? 50; ?>"></div>
                    <div class="form-group"><label>Tax Rate</label><input type="number" step="0.01" name="tax_rate" class="form-control" value="<?php echo $settings['tax_rate'] ?? 0.13; ?>"></div>
                </div>
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>