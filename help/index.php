<?php
$pageTitle = 'Help Center';
$pageDescription = 'Get help with using PageTurner Bookstore. Find guides on shopping, shipping, returns, and more.';
$currentPage = 'help';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container"><div class="breadcrumbs"><a href="../index.php">Home</a> <span>›</span> <span>Help Center</span></div></div>
<section class="section"><div class="container">
<div class="help-container">
    <div class="help-sidebar">
        <ul>
            <li><a href="index.php" class="active"><span class="material-icons">help_outline</span> Help Center</a></li>
            <li><a href="getting-started.php"><span class="material-icons">rocket_launch</span> Getting Started</a></li>
            <li><a href="shopping-guide.php"><span class="material-icons">shopping_cart</span> Shopping Guide</a></li>
            <li><a href="shipping-info.php"><span class="material-icons">local_shipping</span> Shipping Info</a></li>
            <li><a href="returns.php"><span class="material-icons">autorenew</span> Returns & Refunds</a></li>
            <li><a href="faq.php"><span class="material-icons">question_answer</span> FAQ</a></li>
        </ul>
    </div>
    <div class="help-content">
        <h2>Welcome to the Help Center</h2>
        <p>Find everything you need to know about shopping at PageTurner Bookstore. Browse our guides below or use the sidebar to navigate.</p>
        
        <h2>Quick Links</h2>
        <div class="features-grid" style="grid-template-columns: 1fr 1fr;">
            <a href="getting-started.php" class="feature-card" style="text-decoration:none;">
                <div class="feature-icon"><span class="material-icons">rocket_launch</span></div>
                <h3>Getting Started</h3>
                <p>New here? Learn how to create an account and start shopping.</p>
            </a>
            <a href="shopping-guide.php" class="feature-card" style="text-decoration:none;">
                <div class="feature-icon"><span class="material-icons">shopping_cart</span></div>
                <h3>Shopping Guide</h3>
                <p>How to browse, search, and purchase books.</p>
            </a>
            <a href="shipping-info.php" class="feature-card" style="text-decoration:none;">
                <div class="feature-icon"><span class="material-icons">inventory_2</span></div>
                <h3>Shipping Info</h3>
                <p>Delivery times, costs, and tracking.</p>
            </a>
            <a href="returns.php" class="feature-card" style="text-decoration:none;">
                <div class="feature-icon"><span class="material-icons">autorenew</span></div>
                <h3>Returns & Refunds</h3>
                <p>Our hassle-free return policy.</p>
            </a>
        </div>
        
        <h2>Need More Help?</h2>
        <p>Contact our support team:</p>
        <p><span class="material-icons" style="vertical-align: middle;">phone</span> (519) 555-BOOK | <span class="material-icons" style="vertical-align: middle;">email</span> support@pageturner.com</p>
        <p>Or visit our <a href="../contact.php">Contact Page</a> to send us a message.</p>
    </div>
</div>
</div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>