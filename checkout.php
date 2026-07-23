<?php
/**
 * PageTurner Bookstore - Checkout Page
 * Description: Order placement and confirmation
 */
$pageTitle = 'Checkout';
$currentPage = 'checkout';
require_once 'includes/header.php';
requireAuth();

$cartItems = $_SESSION['cart'] ?? [];
if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

$user = getUserById($_SESSION['user_id']);
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $postal = trim($_POST['postal'] ?? '');
    
    if (empty($address) || empty($city) || empty($province) || empty($postal)) {
        $error = 'Please fill in all shipping fields.';
    } else {
        $pdo = getDBConnection();
        if ($pdo) {
            try {
                $pdo->beginTransaction();
                
                $total = 0;
                foreach ($cartItems as $item) {
                    $total += $item['price'] * $item['quantity'];
                }
                $shipping = $total >= 50 ? 0 : 5.99;
                $tax = $total * 0.13;
                $grandTotal = $total + $shipping + $tax;
                
                $orderNum = 'ORD-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, order_number, total_amount, shipping_address, shipping_city, shipping_province, shipping_postal, order_status, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', 'Paid')");
                $stmt->execute([$_SESSION['user_id'], $orderNum, $grandTotal, $address, $city, $province, $postal]);
                $orderId = $pdo->lastInsertId();
                
                foreach ($cartItems as $item) {
                    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, book_id, quantity, unit_price, cover_type, format) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$orderId, $item['book_id'], $item['quantity'], $item['price'], $item['cover_type'], $item['format']]);
                }
                
                $pdo->commit();
                unset($_SESSION['cart']);
                $success = 'Order placed successfully! Your order number is: ' . $orderNum;
                
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Error processing order. Please try again.';
            }
        }
    }
}
?>

<div class="container">
    <div class="breadcrumbs"><a href="index.php">Home</a> <span>›</span> <a href="cart.php">Cart</a> <span>›</span> <span>Checkout</span></div>
</div>

<section class="section">
    <div class="container">
        <?php if ($success): ?>
            <div class="auth-container fade-in" style="text-align: center;">
                <h2><span class="material-icons" style="vertical-align: middle; color: var(--accent-primary);">check_circle</span> Order Confirmed!</h2>
                <p style="font-size: 1.2rem; margin: 20px 0;"><?php echo htmlspecialchars($success); ?></p>
                <p>We'll send you a confirmation email shortly.</p>
                <a href="orders.php" class="btn btn-primary" style="margin-top: 20px;">View My Orders</a>
                <a href="index.php" class="btn btn-secondary" style="margin-top: 20px; margin-left: 10px;">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="section-title"><h2>Checkout</h2></div>
            <?php if (isset($error)): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 1000px; margin: 0 auto;">
                <div class="card" style="padding: 30px;">
                    <h3>Shipping Information</h3>
                    <form method="POST" action="checkout.php" class="needs-validation">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="address">Address *</label>
                            <input type="text" id="address" name="address" class="form-control" required placeholder="Street address">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="province">Province *</label>
                                <select id="province" name="province" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="ON">Ontario</option>
                                    <option value="QC">Quebec</option>
                                    <option value="BC">British Columbia</option>
                                    <option value="AB">Alberta</option>
                                    <option value="MB">Manitoba</option>
                                    <option value="SK">Saskatchewan</option>
                                    <option value="NS">Nova Scotia</option>
                                    <option value="NB">New Brunswick</option>
                                    <option value="NL">Newfoundland</option>
                                    <option value="PE">Prince Edward Island</option>
                                    <option value="YT">Yukon</option>
                                    <option value="NT">Northwest Territories</option>
                                    <option value="NU">Nunavut</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="postal">Postal Code *</label>
                            <input type="text" id="postal" name="postal" class="form-control" required placeholder="A1A 1A1">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Place Order</button>
                    </form>
                </div>
                
                <div class="card" style="padding: 30px;">
                    <h3>Order Summary</h3>
                    <?php 
                    $total = 0;
                    foreach ($cartItems as $item): 
                        $total += $item['price'] * $item['quantity'];
                    ?>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border-color);">
                            <span><?php echo htmlspecialchars($item['title']); ?> x<?php echo $item['quantity']; ?></span>
                            <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div style="padding: 10px 0; border-bottom: 1px solid var(--border-color);">
                        <div style="display: flex; justify-content: space-between;"><span>Subtotal</span><span>$<?php echo number_format($total, 2); ?></span></div>
                        <div style="display: flex; justify-content: space-between;"><span>Shipping</span><span><?php echo $total >= 50 ? 'Free' : '$5.99'; ?></span></div>
                        <div style="display: flex; justify-content: space-between;"><span>Tax (13%)</span><span>$<?php echo number_format($total * 0.13, 2); ?></span></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 15px 0; font-size: 1.3rem; font-weight: 700; color: var(--accent-primary);">
                        <span>Total</span>
                        <span>$<?php echo number_format($total + ($total >= 50 ? 0 : 5.99) + ($total * 0.13), 2); ?></span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>