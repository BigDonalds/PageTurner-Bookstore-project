<?php
$pageTitle = 'Sitemap';
$currentPage = 'sitemap';
require_once 'includes/header.php';
?>
<div class="container"><div class="breadcrumbs"><a href="index.php">Home</a> <span>›</span> <span>Sitemap</span></div></div>
<section class="section"><div class="container">
<div class="section-title"><h2>Sitemap</h2></div>
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 900px; margin: 0 auto;">
<div class="card" style="padding: 20px;"><h3>Main Pages</h3><a href="index.php">Home</a><br><a href="books.php">Browse Books</a><br><a href="calculator.php">Price Calculator</a><br><a href="about.php">About Us</a><br><a href="contact.php">Contact Us</a><br><a href="sitemap.php">Sitemap</a></div>
<div class="card" style="padding: 20px;"><h3>Account</h3><a href="login.php">Login</a><br><a href="register.php">Register</a><br><a href="profile.php">My Profile</a><br><a href="orders.php">My Orders</a><br><a href="wishlist.php">My Wishlist</a><br><a href="cart.php">Shopping Cart</a></div>
<div class="card" style="padding: 20px;"><h3>Help & Legal</h3><a href="help/index.php">Help Center</a><br><a href="help/getting-started.php">Getting Started</a><br><a href="help/shopping-guide.php">Shopping Guide</a><br><a href="help/shipping-info.php">Shipping Info</a><br><a href="help/returns.php">Returns & Refunds</a><br><a href="help/faq.php">FAQ</a><br><a href="privacy.php">Privacy Policy</a><br><a href="terms.php">Terms of Service</a></div>
</div>
</div></section>
<?php require_once 'includes/footer.php'; ?>