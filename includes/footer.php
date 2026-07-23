<?php
/**
 * PageTurner Bookstore - Footer Template
 * Description: footer included at the bottom of every page
 * Contains site links, social media, and copyright information
 */
?>
    </main>
    
    <!-- Footer -->
    <footer role="contentinfo">
        <div class="footer-grid">
            <!-- About Column -->
            <div class="footer-col">
                <h3>About PageTurner</h3>
                <p>Your premier online destination for books across all genres. We offer competitive prices, fast shipping, and excellent customer service.</p>
                <p><span class="material-icons" style="vertical-align: middle; font-size: 16px;">location_on</span> Windsor, Ontario, Canada</p>
                <p><span class="material-icons" style="vertical-align: middle; font-size: 16px;">phone</span> (519) 555-BOOK</p>
                <p><span class="material-icons" style="vertical-align: middle; font-size: 16px;">email</span> info@pageturner.com</p>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-col">
                <h3>Quick Links</h3>
                <a href="/bookstore/index.php">Home</a>
                <a href="/bookstore/books.php">Browse Books</a>
                <a href="/bookstore/about.php">About Us</a>
                <a href="/bookstore/contact.php">Contact Us</a>
                <a href="/bookstore/calculator.php">Price Calculator</a>
                <a href="/bookstore/sitemap.php">Sitemap</a>
            </div>
            
            <!-- Categories -->
            <div class="footer-col">
                <h3>Categories</h3>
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
            
            <!-- Help & Support -->
            <div class="footer-col">
                <h3>Help & Support</h3>
                <a href="/bookstore/help/index.php">Help Center</a>
                <a href="/bookstore/help/getting-started.php">Getting Started</a>
                <a href="/bookstore/help/shopping-guide.php">Shopping Guide</a>
                <a href="/bookstore/help/shipping-info.php">Shipping Info</a>
                <a href="/bookstore/help/returns.php">Returns & Refunds</a>
                <a href="/bookstore/help/faq.php">FAQ</a>
                <a href="/bookstore/privacy.php">Privacy Policy</a>
                <a href="/bookstore/terms.php">Terms of Service</a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> PageTurner Bookstore. All rights reserved. | 
               Built with PHP & MySQL | 
               <a href="/bookstore/admin/index.php">Admin Panel</a></p>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script src="/bookstore/js/script.js?v=20240722"></script>
    
    <!-- Page-specific JavaScript -->
    <?php if (isset($extraScripts)): ?>
        <?php echo $extraScripts; ?>
    <?php endif; ?>
</body>
</html>