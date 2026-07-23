<?php
$pageTitle = 'My Orders';
$currentPage = 'orders';
require_once 'includes/header.php';
requireAuth();

$orders = getUserOrders($_SESSION['user_id']);
?>

<div class="container">
    <div class="breadcrumbs"><a href="index.php">Home</a> <span>›</span> <a href="profile.php">Profile</a> <span>›</span> <span>My Orders</span></div>
</div>

<section class="section">
    <div class="container">
        <div class="section-title"><h2>My Orders</h2></div>
        
        <?php if (empty($orders)): ?>
            <div style="text-align: center; padding: 60px;">
                <p>You haven't placed any orders yet.</p>
                <a href="books.php" class="btn btn-primary" style="margin-top: 20px;">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Tracking</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td><span class="status-indicator status-<?php echo strtolower($order['order_status']); ?>"><?php echo $order['order_status']; ?></span></td>
                                <td><?php echo $order['payment_status']; ?></td>
                                <td><?php echo $order['tracking_number'] ?: 'N/A'; ?></td>
                                <td><a href="order_detail.php?id=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-primary">View</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>