<?php
/**
 * PageTurner Bookstore - Admin Dashboard
 * Description: Admin panel with site monitoring, stats, and management
 */
$pageTitle = 'Admin Dashboard';

// Start session and load required files before header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$stats = getDashboardStats();
$siteStatus = getSiteStatus();
$salesData = getSalesData(7);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar">
        <h3>Admin Panel</h3>
        <a href="index.php" class="active"><span class="material-icons">dashboard</span> Dashboard</a>
        <a href="books.php"><span class="material-icons">menu_book</span> Manage Books</a>
        <a href="orders.php"><span class="material-icons">inventory_2</span> Orders</a>
        <a href="users.php"><span class="material-icons">people</span> Users</a>
        <a href="messages.php"><span class="material-icons">mail_outline</span> Messages</a>
        <a href="templates.php"><span class="material-icons">palette</span> Templates</a>
        <a href="settings.php"><span class="material-icons">settings</span> Settings</a>
        <a href="../index.php"><span class="material-icons">arrow_back</span> Back to Site</a>
    </div>
    
    <div class="admin-content">
        <h2>Dashboard</h2>
        
        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="number"><?php echo $stats['total_books'] ?? 0; ?></div>
                <div class="label">Total Books</div>
            </div>
            <div class="dashboard-card">
                <div class="number"><?php echo $stats['total_users'] ?? 0; ?></div>
                <div class="label">Total Users</div>
            </div>
            <div class="dashboard-card">
                <div class="number"><?php echo $stats['total_orders'] ?? 0; ?></div>
                <div class="label">Total Orders</div>
            </div>
            <div class="dashboard-card">
                <div class="number">$<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></div>
                <div class="label">Total Revenue</div>
            </div>
            <div class="dashboard-card">
                <div class="number"><?php echo $stats['pending_orders'] ?? 0; ?></div>
                <div class="label">Pending Orders</div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Recent Orders -->
            <div class="card" style="padding: 20px;">
                <h3>Recent Orders</h3>
                <?php if (!empty($stats['recent_orders'])): ?>
                    <table>
                        <thead><tr><th>Order</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($stats['recent_orders'] as $order): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><span class="status-indicator status-<?php echo strtolower($order['order_status']); ?>"><?php echo $order['order_status']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No orders yet.</p>
                <?php endif; ?>
            </div>
            
            <!-- Site Status -->
            <div class="card" style="padding: 20px;">
                <h3>Site Status Monitor</h3>
                <?php if (!empty($siteStatus)): ?>
                    <table>
                        <thead><tr><th>Service</th><th>Status</th><th>Response</th></tr></thead>
                        <tbody>
                            <?php foreach ($siteStatus as $service): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                                    <td>
                                        <span class="status-indicator status-<?php echo $service['status']; ?>">
                                            <span class="status-dot <?php echo $service['status']; ?>"></span>
                                            <?php echo ucfirst($service['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $service['response_time_ms']; ?>ms</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No status data available.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Low Stock Alert -->
        <?php if (!empty($stats['low_stock'])): ?>
            <div class="alert alert-error" style="margin-top: 20px;">
                <h3><span class="material-icons" style="vertical-align: middle;">warning</span> Low Stock Alert</h3>
                <p>The following books have low stock (less than 10):</p>
                <ul>
                    <?php foreach ($stats['low_stock'] as $book): ?>
                        <li><?php echo htmlspecialchars($book['title']); ?> - Only <?php echo $book['stock_quantity']; ?> left!</li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>