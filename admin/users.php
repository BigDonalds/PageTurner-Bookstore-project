<?php
$pageTitle = 'Manage Users';

// Start session and load required files before header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

// Handle toggle active status
if (isset($_GET['toggle_active']) && $pdo) {
    $userId = (int)$_GET['toggle_active'];
    $stmt = $pdo->prepare("SELECT is_active FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    if ($user) {
        $newStatus = $user['is_active'] ? 0 : 1;
        $pdo->prepare("UPDATE users SET is_active = ? WHERE user_id = ?")->execute([$newStatus, $userId]);
    }
    header('Location: users.php');
    exit;
}

$users = $pdo ? $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll() : [];

require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <div class="admin-sidebar"><?php include 'sidebar.php'; ?></div>
    <div class="admin-content">
        <h2>Manage Users</h2>
        <div class="table-container">
            <table>
                <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Name</th><th>Admin</th><th>Active</th><th>Joined</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?></td>
                            <td><?php echo $user['is_admin'] ? '<span class="material-icons" style="color: var(--accent-primary);">check_circle</span>' : '<span class="material-icons" style="color: var(--text-light);">remove_circle_outline</span>'; ?></td>
                            <td><?php echo $user['is_active'] ? '<span class="material-icons" style="color: var(--accent-primary);">check_circle</span>' : '<span class="material-icons" style="color: var(--danger);">cancel</span>'; ?></td>
                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="?toggle_active=<?php echo $user['user_id']; ?>" class="btn btn-sm <?php echo $user['is_active'] ? 'btn-danger' : 'btn-primary'; ?>">
                                    <?php echo $user['is_active'] ? 'Disable' : 'Enable'; ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>