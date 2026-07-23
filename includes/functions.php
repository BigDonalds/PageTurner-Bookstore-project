<?php
/**
 * PageTurner Bookstore - Core Functions
 * Description: utility functions used across the site
 */

/**
 * Get all site settings from database
 * @return array Associative array of settings
 */
function getSiteSettings() {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (PDOException $e) {
        error_log("Error fetching site settings: " . $e->getMessage());
        return [];
    }
}

/**
 * Check if user is logged in
 * @return bool True if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if logged-in user is an admin
 * @return bool True if user is admin
 */
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Require authentication - redirect to login if not authenticated
 */
function requireAuth() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

/**
 * Require admin privileges - redirect if not admin
 */
function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Get cart count from session
 * @return int Number of items in cart
 */
function getCartCount() {
    if (isset($_SESSION['cart'])) {
        return array_sum(array_column($_SESSION['cart'], 'quantity'));
    }
    return 0;
}

/**
 * Format price with currency symbol
 * @param float $price Price to format
 * @return string Formatted price
 */
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

/**
 * Generate star rating HTML
 * @param float $rating Rating value (0-5)
 * @param int $count Number of reviews
 * @return string HTML for star rating
 */
function getStarRating($rating, $count = 0) {
    $html = '<div class="book-rating">';
    $fullStars = floor($rating);
    $halfStar = $rating - $fullStars >= 0.5;
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $fullStars) {
            $html .= '<span class="star">★</span>';
        } elseif ($i == $fullStars + 1 && $halfStar) {
            $html .= '<span class="star">★</span>';
        } else {
            $html .= '<span class="star empty">★</span>';
        }
    }
    
    if ($count > 0) {
        $html .= '<span class="rating-count">(' . $count . ')</span>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Generate pagination links
 * @param int $currentPage Current page number
 * @param int $totalPages Total number of pages
 * @param string $urlPattern URL pattern with %d for page number
 * @return string HTML pagination
 */
function getPagination($currentPage, $totalPages, $urlPattern) {
    if ($totalPages <= 1) return '';
    
    $html = '<div class="pagination">';
    
    // Previous button
    if ($currentPage > 1) {
        $html .= '<a href="' . sprintf($urlPattern, $currentPage - 1) . '">&laquo; Previous</a>';
    }
    
    // Page numbers
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $currentPage) {
            $html .= '<span class="active">' . $i . '</span>';
        } else {
            $html .= '<a href="' . sprintf($urlPattern, $i) . '">' . $i . '</a>';
        }
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $html .= '<a href="' . sprintf($urlPattern, $currentPage + 1) . '">Next &raquo;</a>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Sanitize output for HTML display
 * @param string $data Data to sanitize
 * @return string Sanitized data
 */
function sanitizeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate a secure random token
 * @param int $length Token length
 * @return string Random token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Validate email address
 * @param string $email Email to validate
 * @return bool True if valid
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Get book by ID
 * @param int $bookId Book ID
 * @return array|false Book data or false if not found
 */
function getBookById($bookId) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, c.category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.category_id 
            WHERE b.book_id = ? AND b.is_active = TRUE
        ");
        $stmt->execute([$bookId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching book: " . $e->getMessage());
        return false;
    }
}

/**
 * Get featured books
 * @param int $limit Number of books to return
 * @return array Array of featured books
 */
function getFeaturedBooks($limit = 8) {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, c.category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.category_id 
            WHERE b.is_featured = TRUE AND b.is_active = TRUE 
            ORDER BY b.rating DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching featured books: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all categories
 * @return array Array of categories
 */
function getCategories() {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY category_name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching categories: " . $e->getMessage());
        return [];
    }
}

/**
 * Search books by title, author, or description
 * @param string $query Search query
 * @param int $limit Results limit
 * @return array Array of matching books
 */
function searchBooks($query, $limit = 20) {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, c.category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.category_id 
            WHERE b.is_active = TRUE 
            AND (b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ? OR b.isbn LIKE ?)
            ORDER BY b.rating DESC 
            LIMIT ?
        ");
        $searchTerm = '%' . $query . '%';
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error searching books: " . $e->getMessage());
        return [];
    }
}

/**
 * Get books by category
 * @param int $categoryId Category ID
 * @param int $limit Results limit
 * @param int $offset Results offset
 * @return array Array of books
 */
function getBooksByCategory($categoryId, $limit = 12, $offset = 0) {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, c.category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.category_id 
            WHERE b.category_id = ? AND b.is_active = TRUE 
            ORDER BY b.title 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$categoryId, $limit, $offset]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching books by category: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all active books with pagination
 * @param int $limit Results limit
 * @param int $offset Results offset
 * @return array Array of books
 */
function getAllBooks($limit = 12, $offset = 0) {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, c.category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.category_id 
            WHERE b.is_active = TRUE 
            ORDER BY b.title 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching all books: " . $e->getMessage());
        return [];
    }
}

/**
 * Get total count of active books
 * @return int Total book count
 */
function getTotalBookCount() {
    $pdo = getDBConnection();
    if (!$pdo) return 0;
    
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM books WHERE is_active = TRUE");
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error counting books: " . $e->getMessage());
        return 0;
    }
}

/**
 * Get user by ID
 * @param int $userId User ID
 * @return array|false User data or false
 */
function getUserById($userId) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching user: " . $e->getMessage());
        return false;
    }
}

/**
 * Get user orders
 * @param int $userId User ID
 * @return array Array of orders
 */
function getUserOrders($userId) {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY order_date DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching orders: " . $e->getMessage());
        return [];
    }
}

/**
 * Get order items
 * @param int $orderId Order ID
 * @return array Array of order items
 */
function getOrderItems($orderId) {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("
            SELECT oi.*, b.title, b.image_url 
            FROM order_items oi 
            LEFT JOIN books b ON oi.book_id = b.book_id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching order items: " . $e->getMessage());
        return [];
    }
}

/**
 * Get site monitoring status
 * @return array Array of service statuses
 */
function getSiteStatus() {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->query("
            SELECT * FROM site_logs 
            ORDER BY checked_at DESC 
            LIMIT 10
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching site status: " . $e->getMessage());
        return [];
    }
}

/**
 * Log site service status
 * @param string $service Service name
 * @param string $status Status (online/offline/degraded)
 * @param int $responseTime Response time in ms
 */
function logSiteStatus($service, $status, $responseTime = 0) {
    $pdo = getDBConnection();
    if (!$pdo) return;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO site_logs (service_name, status, response_time_ms) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$service, $status, $responseTime]);
    } catch (PDOException $e) {
        error_log("Error logging site status: " . $e->getMessage());
    }
}

/**
 * Get sales data for charts
 * @param int $days Number of days to look back
 * @return array Array of daily sales data
 */
function getSalesData($days = 7) {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    try {
        $stmt = $pdo->prepare("
            SELECT DATE(order_date) as date, SUM(total_amount) as total 
            FROM orders 
            WHERE order_date >= DATE_SUB(NOW(), INTERVAL ? DAY) 
            AND order_status != 'Cancelled'
            GROUP BY DATE(order_date) 
            ORDER BY date
        ");
        $stmt->execute([$days]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching sales data: " . $e->getMessage());
        return [];
    }
}

/**
 * Get dashboard statistics for admin
 * @return array Array of statistics
 */
function getDashboardStats() {
    $pdo = getDBConnection();
    if (!$pdo) return [];
    
    $stats = [];
    
    try {
        // Total books
        $stats['total_books'] = $pdo->query("SELECT COUNT(*) FROM books WHERE is_active = TRUE")->fetchColumn();
        
        // Total users
        $stats['total_users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        
        // Total orders
        $stats['total_orders'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        
        // Total revenue
        $stats['total_revenue'] = $pdo->query("
            SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status != 'Cancelled'
        ")->fetchColumn();
        
        // Pending orders
        $stats['pending_orders'] = $pdo->query("
            SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'
        ")->fetchColumn();
        
        // Recent orders (last 5)
        $stats['recent_orders'] = $pdo->query("
            SELECT * FROM orders ORDER BY order_date DESC LIMIT 5
        ")->fetchAll();
        
        // Low stock books
        $stats['low_stock'] = $pdo->query("
            SELECT * FROM books WHERE stock_quantity < 10 AND is_active = TRUE ORDER BY stock_quantity ASC LIMIT 5
        ")->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Error fetching dashboard stats: " . $e->getMessage());
    }
    
    return $stats;
}
?>