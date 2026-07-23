<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Debug prints

// Catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        error_log("Fatal error: " . print_r($error, true));
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Server error occurred. Check logs.']);
            exit;
        }
    }
});

$pageTitle = 'My Wishlist';
$currentPage = 'wishlist';

// Start session for AJAX requests
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load database configuration first
require_once 'config/database.php';

// Handle add to wishlist
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_POST['book_id'])) {
    try {
        require_once 'includes/functions.php';
        requireAuth();
        $bookId = (int)$_POST['book_id'];
        $pdo = getDBConnection();
        
        if (!$pdo) {
            throw new Exception('Database connection failed');
        }
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO wishlist (user_id, book_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $bookId]);
        
        // Check if this is an AJAX request
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Item added to wishlist!']);
            exit;
        }
        
        $_SESSION['wishlist_message'] = 'Item added to wishlist!';
        $_SESSION['wishlist_message_type'] = 'success';
    } catch (Exception $e) {
        error_log("Exception in add to wishlist: " . $e->getMessage());
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            exit;
        }
    }
    // Redirect back to the page user came from
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header('Location: ' . $redirect);
    exit;
}

// Handle remove from wishlist
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['book_id'])) {
    try {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        require_once 'includes/functions.php';
        requireAuth();
        $bookId = (int)$_GET['book_id'];
        $pdo = getDBConnection();
        
        if (!$pdo) {
            throw new Exception('Database connection failed');
        }
        
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$_SESSION['user_id'], $bookId]);
        
        // Check if this is an AJAX request
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Item removed from wishlist.']);
            exit;
        }
        
        $_SESSION['wishlist_message'] = 'Item removed from wishlist.';
        $_SESSION['wishlist_message_type'] = 'info';
    } catch (Exception $e) {
        error_log("Exception in remove from wishlist: " . $e->getMessage());
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            exit;
        }
    }
    // Stay on wishlist page
    header('Location: wishlist.php');
    exit;
}

require_once 'includes/header.php';

// Get flash message
$wishlistMessage = $_SESSION['wishlist_message'] ?? '';
$wishlistMessageType = $_SESSION['wishlist_message_type'] ?? '';
unset($_SESSION['wishlist_message'], $_SESSION['wishlist_message_type']);

// Get wishlist items
$wishlistItems = [];
$dbError = '';
$pdo = getDBConnection();
if ($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT w.*, b.title, b.author, b.price, b.discount_price, b.image_url, b.rating, b.review_count
            FROM wishlist w 
            JOIN books b ON w.book_id = b.book_id 
            WHERE w.user_id = ? AND b.is_active = TRUE
            ORDER BY w.added_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $wishlistItems = $stmt->fetchAll();
    } catch (PDOException $e) {
        $dbError = "Database error: " . $e->getMessage();
        error_log("Error fetching wishlist: " . $e->getMessage());
        $wishlistItems = [];
    }
}
?>

<div class="container">
    <div class="breadcrumbs"><a href="index.php">Home</a> <span>›</span> <a href="profile.php">Profile</a> <span>›</span> <span>My Wishlist</span></div>
</div>

<section class="section">
    <div class="container">
        <div class="section-title"><h2>My Wishlist</h2></div>
        
        <?php if ($dbError): ?>
            <div class="alert alert-error" style="max-width: 800px; margin: 0 auto 20px;">
                <?php echo htmlspecialchars($dbError); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($wishlistMessage): ?>
            <div class="alert alert-<?php echo $wishlistMessageType; ?>" style="max-width: 800px; margin: 0 auto 20px; text-align: center; padding: 30px;">
                <h3 style="margin-top: 0; margin-bottom: 15px;"><?php echo htmlspecialchars($wishlistMessage); ?></h3>
                <div style="margin-top: 20px;">
                    <a href="books.php" class="btn btn-primary">Browse Books</a>
                    <a href="wishlist.php" class="btn btn-secondary" style="margin-left: 10px;">View Wishlist</a>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (empty($wishlistItems)): ?>
            <div style="text-align: center; padding: 60px;">
                <p>Your wishlist is empty.</p>
                <a href="books.php" class="btn btn-primary" style="margin-top: 20px;">Browse Books</a>
            </div>
        <?php else: ?>
            <div class="book-grid">
                <?php foreach ($wishlistItems as $item): ?>
                    <div class="book-card">
                        <a href="book_detail.php?id=<?php echo $item['book_id']; ?>">
                            <div class="book-image">
                                <img src="uploads/images/<?php echo htmlspecialchars($item['image_url'] ?? 'placeholder.jpg'); ?>" 
                                     alt="<?php echo htmlspecialchars($item['title']); ?>"
                                     onerror="this.src='uploads/images/placeholder.jpg'">
                            </div>
                        </a>
                        <div class="book-info">
                            <h3 class="book-title"><a href="book_detail.php?id=<?php echo $item['book_id']; ?>"><?php echo htmlspecialchars($item['title']); ?></a></h3>
                            <p class="book-author">by <?php echo htmlspecialchars($item['author']); ?></p>
                            <?php echo getStarRating($item['rating'], $item['review_count']); ?>
                            <div class="book-price">
                                <?php if ($item['discount_price']): ?>
                                    $<?php echo number_format($item['discount_price'], 2); ?>
                                    <span class="original-price">$<?php echo number_format($item['price'], 2); ?></span>
                                <?php else: ?>
                                    $<?php echo number_format($item['price'], 2); ?>
                                <?php endif; ?>
                            </div>
                            <div style="display: flex; gap: 5px; margin-top: 10px;">
                                <a href="book_detail.php?id=<?php echo $item['book_id']; ?>" class="btn btn-primary btn-sm" style="flex: 1;">View</a>
                                <a href="#" class="btn btn-danger btn-sm wishlist-remove-btn" data-book-id="<?php echo $item['book_id']; ?>">Remove</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Wishlist AJAX functionality
document.querySelectorAll('.wishlist-remove-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const bookId = this.dataset.bookId;
        const bookCard = this.closest('.book-card');
        
        if (confirm('Are you sure you want to remove this item from your wishlist?')) {
            fetch(`wishlist.php?action=remove&book_id=${bookId}&ajax=1`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    bookCard.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => {
                        bookCard.remove();
                        showNotification(data.message, 'success');
                        // Check if wishlist is empty
                        if (document.querySelectorAll('.book-card').length === 0) {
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

<?php require_once 'includes/footer.php'; ?>