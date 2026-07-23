<?php
/**
 * PageTurner Bookstore - Book Detail Page
 * Description: Shows detailed information about a single book with options
 */
$currentPage = 'book_detail';

require_once 'includes/header.php';

$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = getBookById($bookId);

if (!$book) {
    echo '<div class="container"><div class="alert alert-error">Book not found.</div></div>';
    require_once 'includes/footer.php';
    exit;
}

$pageTitle = $book['title'];
$pageDescription = substr($book['description'], 0, 160);
$pageKeywords = $book['title'] . ', ' . $book['author'] . ', book, ' . ($book['category_name'] ?? '');

// Get flash messages
$cartMessage = $_SESSION['cart_message'] ?? '';
$cartMessageType = $_SESSION['cart_message_type'] ?? '';
$wishlistMessage = $_SESSION['wishlist_message'] ?? '';
$wishlistMessageType = $_SESSION['wishlist_message_type'] ?? '';
unset($_SESSION['cart_message'], $_SESSION['cart_message_type'], $_SESSION['wishlist_message'], $_SESSION['wishlist_message_type']);
?>

<!-- Breadcrumbs -->
<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Home</a>
        <span>›</span>
        <a href="books.php">Books</a>
        <span>›</span>
        <span><?php echo htmlspecialchars($book['title']); ?></span>
    </div>
</div>

<?php if ($cartMessage): ?>
    <div class="container">
        <div class="alert alert-<?php echo $cartMessageType; ?>" style="max-width: 800px; margin: 20px auto; text-align: center; padding: 30px;">
            <h3 style="margin-top: 0; margin-bottom: 15px;"><?php echo htmlspecialchars($cartMessage); ?></h3>
            <div style="margin-top: 20px;">
                <a href="cart.php" class="btn btn-primary">View Cart</a>
                <a href="books.php" class="btn btn-secondary" style="margin-left: 10px;">Continue Shopping</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($wishlistMessage): ?>
    <div class="container">
        <div class="alert alert-<?php echo $wishlistMessageType; ?>" style="max-width: 800px; margin: 20px auto; text-align: center; padding: 30px;">
            <h3 style="margin-top: 0; margin-bottom: 15px;"><?php echo htmlspecialchars($wishlistMessage); ?></h3>
            <div style="margin-top: 20px;">
                <a href="wishlist.php" class="btn btn-primary">View Wishlist</a>
                <a href="books.php" class="btn btn-secondary" style="margin-left: 10px;">Continue Shopping</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Book Detail -->
<section class="section">
    <div class="container">
        <div class="book-detail">
            <!-- Book Image -->
            <div class="book-detail-image fade-in">
                <img src="uploads/images/<?php echo htmlspecialchars($book['image_url'] ?? 'placeholder.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                     onerror="this.src='uploads/images/placeholder.jpg'">
            </div>
            
            <!-- Book Info -->
            <div class="book-detail-info fade-in">
                <h1><?php echo htmlspecialchars($book['title']); ?></h1>
                <p class="author">by <?php echo htmlspecialchars($book['author']); ?></p>
                <p class="author" style="font-size: 0.9rem; color: var(--text-light);">
                    Category: <?php echo htmlspecialchars($book['category_name'] ?? 'General'); ?> | 
                    ISBN: <?php echo htmlspecialchars($book['isbn'] ?? 'N/A'); ?>
                </p>
                
                <?php echo getStarRating($book['rating'], $book['review_count']); ?>
                
                <div class="price">
                    <?php if ($book['discount_price'] && $book['discount_price'] < $book['price']): ?>
                        $<?php echo number_format($book['discount_price'], 2); ?>
                        <span style="text-decoration: line-through; color: var(--text-light); font-size: 1.2rem; margin-left: 10px;">
                            $<?php echo number_format($book['price'], 2); ?>
                        </span>
                        <span style="color: var(--danger); font-size: 1rem; margin-left: 10px;">
                            Save $<?php echo number_format($book['price'] - $book['discount_price'], 2); ?>
                        </span>
                    <?php else: ?>
                        $<?php echo number_format($book['price'], 2); ?>
                    <?php endif; ?>
                </div>
                
                <div class="description">
                    <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                </div>
                
                <!-- Book Details Table -->
                <table style="margin: 20px 0; width: 100%;">
                    <tr><td><strong>Publisher:</strong></td><td><?php echo htmlspecialchars($book['publisher'] ?? 'N/A'); ?></td></tr>
                    <tr><td><strong>Published:</strong></td><td><?php echo htmlspecialchars($book['publish_year'] ?? 'N/A'); ?></td></tr>
                    <tr><td><strong>Pages:</strong></td><td><?php echo htmlspecialchars($book['pages'] ?? 'N/A'); ?></td></tr>
                    <tr><td><strong>Language:</strong></td><td><?php echo htmlspecialchars($book['language'] ?? 'English'); ?></td></tr>
                    <tr><td><strong>Stock:</strong></td><td><?php echo $book['stock_quantity'] > 0 ? 'In Stock (' . $book['stock_quantity'] . ')' : 'Out of Stock'; ?></td></tr>
                </table>
                
                <!-- Options Form -->
                <form id="addToCartForm" method="POST">
                    <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                    
                    <div class="book-options">
                        <select name="cover_type" id="cover_type" class="form-control" onchange="calculateQuote()">
                            <option value="Paperback">Paperback</option>
                            <option value="Hardcover">Hardcover (+$5.00)</option>
                        </select>
                        
                        <select name="format" id="format" class="form-control" onchange="calculateQuote()">
                            <option value="Standard">Standard</option>
                            <option value="Large Print">Large Print (+$3.00)</option>
                            <option value="Audio">Audio (+$8.00)</option>
                        </select>
                    </div>
                    
                    <div class="quantity-selector" id="bookDetailQuantity">
                        <button type="button" onclick="adjustQuantity(-1)">-</button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo $book['stock_quantity']; ?>" onchange="calculateQuote()">
                        <button type="button" onclick="adjustQuantity(1)">+</button>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                        Add to Cart - <span id="dynamic_price">$<?php echo number_format($book['discount_price'] ?: $book['price'], 2); ?></span>
                    </button>
                </form>
                
                <!-- Add to Wishlist -->
                <?php if (isLoggedIn()): ?>
                    <form id="addToWishlistForm" method="POST" style="margin-top: 10px;">
                        <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                        <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 6px;"><span class="material-icons" style="font-size: 1.1rem;">favorite</span> Add to Wishlist</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="section" style="background: var(--bg-tertiary);">
    <div class="container">
        <div class="section-title">
            <h2>Customer Reviews</h2>
        </div>
        
        <?php
        // Get reviews for this book
        $pdo = getDBConnection();
        $reviews = [];
        if ($pdo) {
            $stmt = $pdo->prepare("
                SELECT r.*, u.username 
                FROM reviews r 
                JOIN users u ON r.user_id = u.user_id 
                WHERE r.book_id = ? AND r.is_approved = TRUE 
                ORDER BY r.created_at DESC
            ");
            $stmt->execute([$bookId]);
            $reviews = $stmt->fetchAll();
        }
        ?>
        
        <?php if (!empty($reviews)): ?>
            <div style="max-width: 800px; margin: 0 auto;">
                <?php foreach ($reviews as $review): ?>
                    <div class="card" style="padding: 20px; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <strong><?php echo htmlspecialchars($review['username']); ?></strong>
                            <span style="color: #f1c40f;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    ★
                                <?php endfor; ?>
                                <small style="color: var(--text-light);"><?php echo $review['rating']; ?>/5</small>
                            </span>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                        <small style="color: var(--text-light);"><?php echo date('F j, Y', strtotime($review['created_at'])); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center;">No reviews yet. Be the first to review this book!</p>
        <?php endif; ?>
        
                <!-- Review Form -->
        <?php if (isLoggedIn()): ?>
            <div style="max-width: 600px; margin: 30px auto 0;">
                <h3>Write a Review</h3>
                <form id="reviewForm" method="POST">
                    <input type="hidden" name="book_id" value="<?php echo $bookId; ?>">
                    <div class="form-group">
                        <label>Rating</label>
                        <input type="hidden" name="rating" id="rating_value" value="0">
                        <div class="star-rating" style="font-size: 1.5rem; cursor: pointer;">
                            <span class="star empty" data-value="1" onclick="setRating(1)">★</span>
                            <span class="star empty" data-value="2" onclick="setRating(2)">★</span>
                            <span class="star empty" data-value="3" onclick="setRating(3)">★</span>
                            <span class="star empty" data-value="4" onclick="setRating(4)">★</span>
                            <span class="star empty" data-value="5" onclick="setRating(5)">★</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="review_text">Your Review</label>
                        <textarea name="review_text" id="review_text" class="form-control" placeholder="Share your thoughts about this book..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
        <?php else: ?>
            <p style="text-align: center; margin-top: 20px;">
                <a href="login.php">Login</a> to write a review.
            </p>
        <?php endif; ?>
    </div>
</section>

<script>
// Adjust quantity by delta (avoids double-firing from global initQuantitySelectors)
function adjustQuantity(delta) {
    const input = document.getElementById('quantity');
    let val = parseInt(input.value) || 1;
    const min = parseInt(input.min) || 1;
    const max = parseInt(input.max) || 999;
    const newVal = Math.min(max, Math.max(min, val + delta));
    if (newVal !== val) {
        input.value = newVal;
        calculateQuote();
    }
}

// Dynamic price calculation on book detail page
function calculateQuote() {
    const basePrice = <?php echo $book['discount_price'] ?: $book['price']; ?>;
    const coverType = document.getElementById('cover_type').value;
    const format = document.getElementById('format').value;
    const quantity = parseInt(document.getElementById('quantity').value) || 1;
    
    let coverSurcharge = coverType === 'Hardcover' ? 5.00 : 0;
    let formatSurcharge = format === 'Large Print' ? 3.00 : (format === 'Audio' ? 8.00 : 0);
    
    const unitPrice = basePrice + coverSurcharge + formatSurcharge;
    const total = unitPrice * quantity;
    
    document.getElementById('dynamic_price').textContent = '$' + total.toFixed(2);
}

// Set rating for review form
function setRating(value) {
    document.getElementById('rating_value').value = value;
    document.querySelectorAll('.star-rating .star').forEach(star => {
        const starValue = parseInt(star.dataset.value);
        star.classList.toggle('active', starValue <= value);
        star.classList.toggle('empty', starValue > value);
    });
}

// Test AJAX connection
console.log('Testing AJAX connection...');
fetch('cart.php?ajax=test')
    .then(r => r.json())
    .then(d => console.log('AJAX test result:', d))
    .catch(e => console.error('AJAX test failed:', e));

// Update cart count from server on page load
if (typeof updateCartCount === 'function') {
    updateCartCount();
}
// AJAX Add to Cart
document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'add');
    
    fetch('cart.php?action=add&ajax=1', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.text().then(text => {
            console.log('Response text:', text);
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error:', e);
                throw new Error('Invalid response from server');
            }
        });
    })
    .then(data => {
        if (data.success) {
            // Show success message
            showNotification(data.message || 'Item added to cart successfully!', 'success');
            // Update cart count from server
            if (typeof updateCartCount === 'function') {
                updateCartCount();
            }
        } else {
            showNotification(data.message || 'Error adding item to cart.', 'error');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showNotification('Error: ' + error.message + '. Check console (F12) for details.', 'error');
    });
});

// AJAX Add to Wishlist
<?php if (isLoggedIn()): ?>
document.getElementById('addToWishlistForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'add');
    
    fetch('wishlist.php?action=add&ajax=1', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Wishlist response status:', response.status);
        return response.text().then(text => {
            console.log('Wishlist response text:', text);
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Wishlist JSON parse error:', e);
                throw new Error('Invalid response from server');
            }
        });
    })
    .then(data => {
        if (data.success) {
            showNotification(data.message || 'Item added to wishlist!', 'success');
            // Update cart count from server
            if (typeof updateCartCount === 'function') {
                updateCartCount();
            }
        } else {
            showNotification(data.message || 'Error adding item to wishlist.', 'error');
        }
    })
    .catch(error => {
        console.error('Wishlist fetch error:', error);
        showNotification('Error: ' + error.message + '. Check console (F12) for details.', 'error');
    });
});
<?php endif; ?>

// AJAX Review Submission
const reviewForm = document.getElementById('reviewForm');
if (reviewForm) {
    reviewForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const rating = parseInt(document.getElementById('rating_value').value);
        const reviewText = document.getElementById('review_text').value.trim();
        
        if (rating < 1 || rating > 5) {
            showNotification('Please select a rating (1-5 stars).', 'error');
            return;
        }
        if (reviewText.length < 10) {
            showNotification('Please write a review of at least 10 characters.', 'error');
            return;
        }
        
        const formData = new FormData(this);
        
        fetch('api/submit_review.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message || 'Review submitted successfully!', 'success');
                // Reload page to show the new review
                setTimeout(() => location.reload(), 1500);
            } else {
                showNotification(data.message || 'Error submitting review.', 'error');
            }
        })
        .catch(error => {
            showNotification('Error submitting review. Please try again.', 'error');
        });
    });
}

// Show notification
function showNotification(message, type) {
    // Remove existing notification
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