<?php
/**
 * PageTurner Bookstore - Shopping Cart Page
 * Description: Displays cart items and handles add/remove/checkout
 */
error_reporting(E_ALL);
ini_set('display_errors', 0); // Debug prints

// Catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        error_log("Fatal error in cart.php: " . print_r($error, true));
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $error['message']]);
            exit;
        }
    }
});

$pageTitle = 'Shopping Cart';
$pageDescription = 'View and manage your shopping cart at PageTurner Bookstore.';
$currentPage = 'cart';

// Start session for AJAX requests
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load database configuration first
require_once 'config/database.php';

// Load required functions
require_once 'includes/functions.php';

// Simple AJAX test
if (isset($_GET['ajax']) && $_GET['ajax'] === 'test') {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'AJAX is working!', 'get' => $_GET, 'post' => $_POST]);
    exit;
}

// Handle add to cart
if (isset($_GET['action']) && $_GET['action'] === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $bookId = (int)($_POST['book_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        $coverType = $_POST['cover_type'] ?? 'Paperback';
        $format = $_POST['format'] ?? 'Standard';
        
        error_log("Add to cart - Book ID: $bookId, Quantity: $quantity, AJAX: " . (isset($_GET['ajax']) ? 'yes' : 'no'));
        
        if ($bookId > 0) {
            $book = getBookById($bookId);
            error_log("Book found: " . ($book ? 'yes' : 'no'));
            
            if ($book) {
                $item = [
                    'book_id' => $bookId,
                    'title' => $book['title'],
                    'price' => $book['discount_price'] ?: $book['price'],
                    'quantity' => $quantity,
                    'cover_type' => $coverType,
                    'format' => $format,
                    'image' => $book['image_url']
                ];
                
                if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
                
                $found = false;
                foreach ($_SESSION['cart'] as &$cartItem) {
                    if ($cartItem['book_id'] == $bookId && $cartItem['cover_type'] == $coverType && $cartItem['format'] == $format) {
                        $cartItem['quantity'] += $quantity;
                        $found = true;
                        break;
                    }
                }
                if (!$found) $_SESSION['cart'][] = $item;
                
                // Check if this is an AJAX request
                if (isset($_GET['ajax'])) {
                    header('Content-Type: application/json');
                    error_log("Returning AJAX success response");
                    echo json_encode(['success' => true, 'message' => 'Item added to cart successfully!']);
                    exit;
                }
                
                $_SESSION['cart_message'] = 'Item added to cart successfully!';
                $_SESSION['cart_message_type'] = 'success';
                // Redirect back to the page user came from
                $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
                header('Location: ' . $redirect);
                exit;
            }
        }
        
        // If we get here, something went wrong
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            $errorMsg = "Book not found or invalid ID. Book ID: $bookId";
            error_log("Returning AJAX error response - $errorMsg");
            echo json_encode(['success' => false, 'message' => $errorMsg]);
            exit;
        }
    } catch (Exception $e) {
        error_log("Exception in add to cart: " . $e->getMessage());
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            exit;
        }
    }
}

// Handle remove from cart (AJAX)
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['index'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $index = (int)$_GET['index'];
    if (isset($_SESSION['cart'][$index])) {
        array_splice($_SESSION['cart'], $index, 1);
        
        // Check if this is an AJAX request
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Item removed from cart.']);
            exit;
        }
        
        $_SESSION['cart_message'] = 'Item removed from cart.';
        $_SESSION['cart_message_type'] = 'info';
    }
    header('Location: cart.php');
    exit;
}

// Handle update quantity (AJAX)
if (isset($_GET['action']) && $_GET['action'] === 'update' && isset($_GET['index']) && isset($_GET['qty'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $index = (int)$_GET['index'];
    $qty = max(1, (int)$_GET['qty']);
    if (isset($_SESSION['cart'][$index])) {
        $_SESSION['cart'][$index]['quantity'] = $qty;
        
        // Check if this is an AJAX request
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Cart updated successfully!', 'new_total' => $_SESSION['cart'][$index]['quantity'] * $_SESSION['cart'][$index]['price']]);
            exit;
        }
        
        $_SESSION['cart_message'] = 'Cart updated successfully!';
        $_SESSION['cart_message_type'] = 'success';
    }
    header('Location: cart.php');
    exit;
}

require_once 'includes/header.php';

// Get cart items from session
$cartItems = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get flash message
$cartMessage = $_SESSION['cart_message'] ?? '';
$cartMessageType = $_SESSION['cart_message_type'] ?? '';
unset($_SESSION['cart_message'], $_SESSION['cart_message_type']);
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Home</a>
        <span>›</span>
        <span>Shopping Cart</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Shopping Cart</h2>
            <p><?php echo count($cartItems); ?> item(s) in your cart</p>
        </div>
        
        <?php if ($cartMessage): ?>
            <div class="alert alert-<?php echo $cartMessageType; ?>" style="max-width: 800px; margin: 0 auto 20px; text-align: center; padding: 30px;">
                <h3 style="margin-top: 0; margin-bottom: 15px;"><?php echo htmlspecialchars($cartMessage); ?></h3>
                <div style="margin-top: 20px;">
                    <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                    <a href="cart.php" class="btn btn-secondary" style="margin-left: 10px;">View Cart</a>
                </div>
            </div>
        <?php endif; ?>
         
        <?php if (empty($cartItems)): ?>
            <div style="text-align: center; padding: 60px;">
                <p style="font-size: 1.2rem;">Your cart is empty.</p>
                <p>Browse our collection and add some books!</p>
                <a href="books.php" class="btn btn-primary" style="margin-top: 20px;">Browse Books</a>
            </div>
        <?php else: ?>
            <div style="max-width: 800px; margin: 0 auto;">
                <?php foreach ($cartItems as $index => $item): ?>
                    <div class="cart-item fade-in">
                        <div class="cart-item-image">
                            <img src="uploads/images/<?php echo htmlspecialchars($item['image'] ?? 'placeholder.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>"
                                 onerror="this.src='uploads/images/placeholder.jpg'">
                        </div>
                        <div>
                            <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                            <p style="color: var(--text-secondary); font-size: 0.9rem;">
                                Cover: <?php echo htmlspecialchars($item['cover_type']); ?> | 
                                Format: <?php echo htmlspecialchars($item['format']); ?>
                            </p>
                            <p style="color: var(--accent-primary); font-weight: 700;">
                                $<?php echo number_format($item['price'], 2); ?> each
                            </p>
                            <div class="quantity-selector" style="margin-top: 10px;">
                                <a href="#" class="btn btn-sm btn-secondary qty-btn" data-index="<?php echo $index; ?>" data-delta="-1">-</a>
                                <span class="qty-display" style="padding: 0 15px; font-weight: 700;" data-index="<?php echo $index; ?>"><?php echo $item['quantity']; ?></span>
                                <a href="#" class="btn btn-sm btn-secondary qty-btn" data-index="<?php echo $index; ?>" data-delta="1">+</a>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <p class="item-total" data-index="<?php echo $index; ?>" style="font-size: 1.2rem; font-weight: 700; color: var(--accent-primary);">
                                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </p>
                            <a href="#" class="btn btn-sm btn-danger remove-btn" data-index="<?php echo $index; ?>" style="margin-top: 10px;">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <!-- Cart Summary -->
                <div class="card cart-summary" style="padding: 30px; margin-top: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3>Order Summary</h3>
                            <p class="summary-subtotal" style="color: var(--text-secondary);">Subtotal: $<?php echo number_format($total, 2); ?></p>
                            <p class="summary-shipping" style="color: var(--text-secondary);">Shipping: $<?php echo $total >= 50 ? '0.00 (Free)' : '5.99'; ?></p>
                            <p class="summary-tax" style="color: var(--text-secondary);">Tax (13%): $<?php echo number_format($total * 0.13, 2); ?></p>
                            <p class="summary-total" style="font-size: 1.5rem; font-weight: 700; color: var(--accent-primary); margin-top: 10px;">
                                Total: $<?php echo number_format($total + ($total >= 50 ? 0 : 5.99) + ($total * 0.13), 2); ?>
                            </p>
                        </div>
                        <div>
                            <?php if (isLoggedIn()): ?>
                                <a href="checkout.php" class="btn btn-primary btn-lg">Proceed to Checkout</a>
                            <?php else: ?>
                                <p style="margin-bottom: 10px;">Please login to checkout.</p>
                                <a href="login.php" class="btn btn-primary">Login</a>
                                <a href="register.php" class="btn btn-secondary" style="margin-left: 10px;">Register</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Cart AJAX functionality
function updateCartDisplay() {
    location.reload();
}

// Quantity button handlers
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const index = this.dataset.index;
        const delta = parseInt(this.dataset.delta);
        const qtyDisplay = document.querySelector(`.qty-display[data-index="${index}"]`);
        const currentQty = parseInt(qtyDisplay.textContent);
        const newQty = Math.max(1, currentQty + delta);
        
        fetch(`cart.php?action=update&index=${index}&qty=${newQty}&ajax=1`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                qtyDisplay.textContent = newQty;
                // Update this item's total display
                const itemTotalEl = document.querySelector(`.item-total[data-index="${index}"]`);
                if (itemTotalEl) {
                    // Get price from the response: new_total is quantity * price for this item
                    itemTotalEl.textContent = '$' + parseFloat(data.new_total || 0).toFixed(2);
                }
                showNotification(data.message, 'success');
                // Update totals
                updateCartTotals();
                // Update cart count badge
                if (typeof updateCartCount === 'function') {
                    updateCartCount();
                }
            } else {
                showNotification('Error updating cart.', 'error');
            }
        })
        .catch(error => {
            showNotification('Error updating cart. Please try again.', 'error');
        });
    });
});

// Remove button handlers
document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const index = this.dataset.index;
        const cartItem = this.closest('.cart-item');
        
        if (confirm('Are you sure you want to remove this item?')) {
            fetch(`cart.php?action=remove&index=${index}&ajax=1`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cartItem.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => {
                        cartItem.remove();
                        showNotification(data.message, 'success');
                updateCartTotals();
                        // Update cart count badge
                        if (typeof updateCartCount === 'function') {
                            updateCartCount();
                        }
                        // Check if cart is empty
                        if (document.querySelectorAll('.cart-item').length === 0) {
                            location.reload();
                        }
                    }, 300);
                } else {
                    showNotification('Error removing item.', 'error');
                }
            })
            .catch(error => {
                showNotification('Error removing item. Please try again.', 'error');
            });
        }
    });
});

// Update cart totals dynamically
function updateCartTotals() {
    // Calculate totals from current display values
    let subtotal = 0;
    document.querySelectorAll('.item-total').forEach(el => {
        const priceText = el.textContent.replace('$', '');
        subtotal += parseFloat(priceText) || 0;
    });
    
    const shipping = subtotal >= 50 ? 0 : 5.99;
    const tax = subtotal * 0.13;
    const total = subtotal + shipping + tax;
    
    // Update summary display
    const subtotalEl = document.querySelector('.summary-subtotal');
    const shippingEl = document.querySelector('.summary-shipping');
    const taxEl = document.querySelector('.summary-tax');
    const totalEl = document.querySelector('.summary-total');
    
    if (subtotalEl) subtotalEl.textContent = 'Subtotal: $' + subtotal.toFixed(2);
    if (shippingEl) shippingEl.textContent = 'Shipping: $' + (shipping === 0 ? '0.00 (Free)' : shipping.toFixed(2));
    if (taxEl) taxEl.textContent = 'Tax (13%): $' + tax.toFixed(2);
    if (totalEl) totalEl.textContent = 'Total: $' + total.toFixed(2);
}

// Show notification
function showNotification(message, type) {
    const existing = document.querySelector('.notification-toast');
    if (existing) existing.remove();
    
    const notification = document.createElement('div');
    notification.className = 'notification-toast notification-' + type;
    notification.textContent = message;
    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; padding: 15px 25px; background: ' + (type === 'success' ? '#27ae60' : '#e74c3c') + '; color: white; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); z-index: 9999; animation: slideIn 0.3s ease;';
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add CSS animation styles
const style = document.createElement('style');
style.textContent = '@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } } @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }';
document.head.appendChild(style);
</script>
