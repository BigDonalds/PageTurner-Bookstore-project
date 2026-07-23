<?php
/**
 * PageTurner Bookstore - Header Template
 * Description: header with navigation, theme support, and SEO meta tags
 * This file is included at the top of every page
 * 
 * Variables expected:
 *   $pageTitle - Page title (optional, defaults to site name)
 *   $pageDescription - Meta description (optional)
 *   $pageKeywords - Meta keywords (optional)
 *   $currentPage - Current page identifier for active nav highlighting
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

// Get site settings from database
$siteSettings = getSiteSettings();
$activeTheme = $siteSettings['active_template'] ?? 'spring';
$siteName = $siteSettings['site_name'] ?? 'PageTurner Bookstore';
$siteDescription = $siteSettings['site_description'] ?? 'Your premier online destination for books';

// Set default page metadata
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $siteName : $siteName;
$pageDescription = isset($pageDescription) ? $pageDescription : $siteDescription;
$pageKeywords = isset($pageKeywords) ? $pageKeywords : ($siteSettings['site_keywords'] ?? 'books, bookstore, reading');
$currentPage = isset($currentPage) ? $currentPage : 'home';

// Get cart count
$cartCount = getCartCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
    <meta name="author" content="PageTurner Bookstore">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Social Media Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($siteName); ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/bookstore/uploads/images/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/bookstore/uploads/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/bookstore/uploads/images/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/bookstore/uploads/images/apple-touch-icon.png">
    
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/bookstore/css/style.css">
    
    <!-- Additional page-specific styles can be added here -->
    <?php if (isset($extraStyles)): ?>
        <?php echo $extraStyles; ?>
    <?php endif; ?>
<style>
/* Cart count badge pulse animation */
.cart-count.pulse {
    animation: cartPulse 0.5s ease;
}
@keyframes cartPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.4); }
}
</style>
<script>
// DEBUG: Theme tracking
console.log('[THEME DEBUG] PHP set body class to: theme-<?php echo $activeTheme; ?>');
console.log('[THEME DEBUG] localStorage theme:', localStorage.getItem('bookstore_theme'));

// Apply user's saved theme preference immediately (overrides PHP default)
(function() {
    const savedTheme = localStorage.getItem('bookstore_theme');
    console.log('[THEME DEBUG] Inline IIFE - savedTheme:', savedTheme);
    if (savedTheme) {
        const applyTheme = function() {
            console.log('[THEME DEBUG] Applying theme from localStorage:', savedTheme);
            document.body.className = 'theme-' + savedTheme;
            console.log('[THEME DEBUG] Body class after apply:', document.body.className);
        };
        if (document.body) {
            console.log('[THEME DEBUG] Body exists, applying immediately');
            applyTheme();
        } else {
            console.log('[THEME DEBUG] Body not yet, waiting for DOMContentLoaded');
            document.addEventListener('DOMContentLoaded', applyTheme);
        }
    } else {
        console.log('[THEME DEBUG] No localStorage theme, keeping PHP default');
    }
})();

// Global cart count updater - defined early so all pages can use it
function updateCartCount() {
    fetch('/bookstore/api/get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            const cartCounts = document.querySelectorAll('.cart-count');
            cartCounts.forEach(el => {
                const oldCount = parseInt(el.textContent) || 0;
                const newCount = data.count;
                el.textContent = newCount;
                el.style.display = newCount > 0 ? 'flex' : 'none';
                if (newCount !== oldCount && newCount > 0) {
                    el.classList.add('pulse');
                    setTimeout(() => el.classList.remove('pulse'), 500);
                }
            });
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Run after DOM ready
document.addEventListener('DOMContentLoaded', updateCartCount);
window.addEventListener('load', updateCartCount);
</script>
</head>
<body class="theme-<?php echo htmlspecialchars($activeTheme); ?>">
    <!-- Header -->
    <header role="banner">
        <div class="header-inner">
            <!-- Logo -->
            <div class="logo">
                <a href="/bookstore/index.php">
                    <img src="/bookstore/uploads/images/logo.svg" alt="<?php echo htmlspecialchars($siteName); ?> Logo" onerror="this.style.display='none'">
                    <h1><?php echo htmlspecialchars($siteName); ?></h1>
                </a>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <div class="menu-toggle" aria-label="Toggle navigation menu" role="button" tabindex="0">
                <span></span>
                <span></span>
                <span></span>
            </div>
            
            <!-- Main Navigation -->
            <nav class="main-nav" role="navigation" aria-label="Main navigation">
                <a href="/bookstore/index.php" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a>
                
                <!-- Books Dropdown -->
                <div class="dropdown">
                    <a href="/bookstore/books.php" class="<?php echo in_array($currentPage, ['books', 'book_detail', 'category']) ? 'active' : ''; ?>">Books</a>
                    <div class="dropdown-content">
                        <a href="/bookstore/books.php">All Books</a>
                        <a href="/bookstore/books.php?category=1">Fiction</a>
                        <a href="/bookstore/books.php?category=2">Non-Fiction</a>
                        <a href="/bookstore/books.php?category=3">Science Fiction</a>
                        <a href="/bookstore/books.php?category=4">Mystery & Thriller</a>
                        <a href="/bookstore/books.php?category=5">Romance</a>
                        <a href="/bookstore/books.php?category=6">Fantasy</a>
                        <a href="/bookstore/books.php?category=7">Biography</a>
                        <a href="/bookstore/books.php?category=8">History</a>
                        <a href="/bookstore/books.php?category=9">Technology</a>
                        <a href="/bookstore/books.php?category=10">Children</a>
                    </div>
                </div>
                
                <a href="/bookstore/calculator.php" class="<?php echo $currentPage === 'calculator' ? 'active' : ''; ?>">Price Calculator</a>
                <a href="/bookstore/about.php" class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>">About</a>
                <a href="/bookstore/contact.php" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contact</a>
                <a href="/bookstore/help/index.php" class="<?php echo $currentPage === 'help' ? 'active' : ''; ?>">Help</a>
                
                <!-- User Menu -->
                <div class="user-menu">
                    <?php if (isLoggedIn()): ?>
                        <div class="dropdown">
                            <a href="#"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
                            <div class="dropdown-content">
                                <a href="/bookstore/profile.php">My Profile</a>
                                <a href="/bookstore/orders.php">My Orders</a>
                                <a href="/bookstore/wishlist.php">My Wishlist</a>
                                <?php if (isAdmin()): ?>
                                    <a href="/bookstore/admin/index.php">Admin Panel</a>
                                <?php endif; ?>
                                <a href="/bookstore/logout.php">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/bookstore/register.php" class="btn btn-primary btn-sm">Login / Register</a>
                    <?php endif; ?>
                    
                    <!-- Cart Icon -->
                    <a href="/bookstore/cart.php" class="cart-icon">
                        <span class="material-icons">shopping_cart</span>
                        <span class="cart-count" style="display: <?php echo $cartCount > 0 ? 'flex' : 'none'; ?>">
                            <?php echo $cartCount; ?>
                        </span>
                    </a>
                    
                </div>
            </nav>
        </div>
    </header>
    
    <!-- Floating Theme Switcher -->
    <div class="theme-float" id="themeFloat">
        <button class="theme-float-btn" id="themeFloatBtn" onclick="toggleThemeMenu()">
            <span class="material-icons">palette</span>
        </button>
        <div class="theme-float-menu" id="themeFloatMenu">
            <button class="theme-float-option <?php echo $activeTheme === 'spring' ? 'active' : ''; ?>" 
                    data-theme="spring" onclick="switchTheme('spring')" title="Spring Theme">
            </button>
            <button class="theme-float-option <?php echo $activeTheme === 'autumn' ? 'active' : ''; ?>" 
                    data-theme="autumn" onclick="switchTheme('autumn')" title="Autumn Theme">
            </button>
            <button class="theme-float-option <?php echo $activeTheme === 'winter' ? 'active' : ''; ?>" 
                    data-theme="winter" onclick="switchTheme('winter')" title="Winter Theme">
            </button>
        </div>
    </div>
    
    <!-- Main Content Area -->
    <main id="main-content" role="main">
