<?php
$pageTitle = 'Template Settings';

// Start session and load required files before header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['active_template'])) {
    if ($pdo) {
        $stmt = $pdo->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'active_template'");
        $stmt->execute([$_POST['active_template']]);
        $msg = 'Template changed to ' . $_POST['active_template'] . '!';
    }
}

$currentTheme = $pdo ? $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'active_template'")->fetchColumn() : 'spring';

require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <div class="admin-sidebar"><?php include 'sidebar.php'; ?></div>
    <div class="admin-content">
        <h2>Template Settings</h2>
        <?php if (isset($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
        <p>Choose a site-wide template theme. This changes the color scheme and layout of the entire website.</p>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
            <?php
            $themes = [
                'spring' => ['name' => 'Spring Garden', 'color' => '#2ecc71', 'desc' => 'Light green/teal - fresh and vibrant'],
                'autumn' => ['name' => 'Autumn Sunset', 'color' => '#e67e22', 'desc' => 'Warm orange/brown - cozy and inviting'],
                'winter' => ['name' => 'Winter Frost', 'color' => '#3498db', 'desc' => 'Cool blue/silver - modern and clean']
            ];
            foreach ($themes as $key => $theme): ?>
                <form method="POST" action="templates.php" onsubmit="localStorage.removeItem('bookstore_theme')">
                    <input type="hidden" name="active_template" value="<?php echo $key; ?>">
                    <div class="card" style="padding: 20px; text-align: center; <?php echo $currentTheme === $key ? 'border: 3px solid ' . $theme['color'] : ''; ?>">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: <?php echo $theme['color']; ?>; margin: 0 auto 15px;"></div>
                        <h3><?php echo $theme['name']; ?></h3>
                        <p style="font-size: 0.9rem;"><?php echo $theme['desc']; ?></p>
                        <button type="submit" class="btn btn-sm <?php echo $currentTheme === $key ? 'btn-primary' : 'btn-secondary'; ?>" style="margin-top: 10px;">
                            <?php echo $currentTheme === $key ? '✓ Active' : 'Apply'; ?>
                        </button>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>