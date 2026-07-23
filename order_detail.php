<?php
$pageTitle = 'Order Details';
$currentPage = 'orders';
require_once 'includes/header.php';
requireAuth();

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pdo = getDBConnection();
$order = null;
$items = [];

if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
    $stmt->execute([$orderId, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if ($order) {
        $items = getOrderItems($orderId);
    }
}

if (!$order) {
    echo '<div class="container"><div class="alert alert-error">Order not found.</div></div>';
    require_once 'includes/footer.php';
    exit;
}
?>

<div class="container">
    <div class="breadcrumbs"><a href="index.php">Home</a> <span>›</span> <a href="orders.php">My Orders</a> <span>›</span> <span>Order <?php echo htmlspecialchars($order['order_number']); ?></span></div>
</div>

<section class="section">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="section-title"><h2>Order <?php echo htmlspecialchars($order['order_number']); ?></h2></div>
            
            <div class="card" style="padding: 30px; margin-bottom: 20px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <h3>Order Info</h3>
                        <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></p>
                        <p><strong>Status:</strong> <span class="status-indicator status-<?php echo strtolower($order['order_status']); ?>"><?php echo $order['order_status']; ?></span></p>
                        <p><strong>Payment:</strong> <?php echo $order['payment_status']; ?></p>
                        <p><strong>Tracking:</strong> <?php echo $order['tracking_number'] ?: 'Not yet shipped'; ?></p>
                    </div>
                    <div>
                        <h3>Shipping To</h3>
                        <p><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                        <p><?php echo htmlspecialchars($order['shipping_city'] . ', ' . $order['shipping_province'] . ' ' . $order['shipping_postal']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="card" style="padding: 30px;">
                <h3>Items</h3>
                <table>
                    <thead><tr><th>Book</th><th>Options</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['title']); ?></td>
                                <td><?php echo htmlspecialchars($item['cover_type'] . ' / ' . $item['format']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                                <td>$<?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><td colspan="4" style="text-align: right;"><strong>Total:</strong></td><td><strong>$<?php echo number_format($order['total_amount'], 2); ?></strong></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>