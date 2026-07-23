<?php
/**
 * PageTurner Bookstore - Home Page
 * Description: Main landing page with featured books, hero section, and features
 */
$pageTitle = 'Home';
$pageDescription = 'Welcome to PageTurner Bookstore - Your premier online destination for books across all genres. Browse our collection of fiction, non-fiction, sci-fi, and more.';
$pageKeywords = 'bookstore, online books, buy books, reading, literature, book shop';
$currentPage = 'home';

require_once 'includes/header.php';

// Get featured books from database
$featuredBooks = getFeaturedBooks(8);
$categories = getCategories();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content fade-in">
        <h2>Discover Your Next Great Read</h2>
        <p>Explore thousands of books across all genres. From gripping thrillers to heartwarming romances, we have something for every reader.</p>
        <a href="books.php" class="btn btn-primary btn-lg">Browse Collection</a>
        <a href="calculator.php" class="btn btn-secondary btn-lg" style="margin-left: 10px;">Calculate Price</a>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose PageTurner?</h2>
        </div>
        <div class="features-grid">
            <div class="feature-card fade-in">
                <div class="feature-icon"><span class="material-icons">menu_book</span></div>
                <h3>Vast Collection</h3>
                <p>Over 20,000 books across 10+ genres with multiple format options including paperback, hardcover, large print, and audio.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon"><span class="material-icons">local_shipping</span></div>
                <h3>Free Shipping</h3>
                <p>Free standard shipping on orders over $50. Fast delivery across Canada and the United States.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon"><span class="material-icons">payments</span></div>
                <h3>Best Prices</h3>
                <p>Competitive prices with daily deals and discounts. Use our price calculator to find the best options for you.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon"><span class="material-icons">star</span></div>
                <h3>Customer Reviews</h3>
                <p>Read honest reviews from fellow readers. Rate and review books to help the community.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Books Section -->
<section class="section" style="background: var(--bg-tertiary);">
    <div class="container">
        <div class="section-title">
            <h2>Featured Books</h2>
            <p>Hand-picked selections our readers love</p>
        </div>
        
        <div class="book-grid">
            <?php if (!empty($featuredBooks)): ?>
                <?php foreach ($featuredBooks as $book): ?>
                    <div class="book-card fade-in">
                        <?php if ($book['discount_price'] && $book['discount_price'] < $book['price']): ?>
                            <span class="badge badge-sale">Sale</span>
                        <?php endif; ?>
                        <a href="book_detail.php?id=<?php echo $book['book_id']; ?>">
                            <div class="book-image">
                                <img src="/bookstore/uploads/images/<?php echo htmlspecialchars($book['image_url'] ?? 'placeholder.jpg'); ?>" 
                                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                                     onerror="this.src='/bookstore/uploads/images/placeholder.jpg'">
                            </div>
                        </a>
                        <div class="book-info">
                            <h3 class="book-title">
                                <a href="book_detail.php?id=<?php echo $book['book_id']; ?>">
                                    <?php echo htmlspecialchars($book['title']); ?>
                                </a>
                            </h3>
                            <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                            <?php echo getStarRating($book['rating'], $book['review_count']); ?>
                            <div class="book-price">
                                <?php if ($book['discount_price'] && $book['discount_price'] < $book['price']): ?>
                                    $<?php echo number_format($book['discount_price'], 2); ?>
                                    <span class="original-price">$<?php echo number_format($book['price'], 2); ?></span>
                                <?php else: ?>
                                    $<?php echo number_format($book['price'], 2); ?>
                                <?php endif; ?>
                            </div>
                            <a href="book_detail.php?id=<?php echo $book['book_id']; ?>" class="btn btn-primary btn-sm" style="margin-top: 10px; width: 100%;">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1 / -1;">No featured books available at the moment. Please check back later.</p>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="books.php" class="btn btn-primary">View All Books</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Browse by Category</h2>
            <p>Find your perfect read</p>
        </div>
        
        <div class="features-grid">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <a href="books.php?category=<?php echo $category['category_id']; ?>" class="feature-card fade-in" style="text-decoration: none;">
                        <div class="feature-icon">
                            <?php
                            $materialIcons = ['menu_book', 'book', 'rocket_launch', 'search', 'favorite', 'auto_stories', 'person', 'history', 'computer', 'child_care'];
                            echo '<span class="material-icons">' . ($materialIcons[$category['category_id'] - 1] ?? 'menu_book') . '</span>';
                            ?>
                        </div>
                        <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                        <p><?php echo htmlspecialchars($category['category_description']); ?></p>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Interactive Map Section -->
<section class="section" style="background: var(--bg-tertiary);">
    <div class="container">
        <div class="section-title">
            <h2>Visit Our Store</h2>
            <p>Located in the heart of Windsor, Ontario</p>
        </div>
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d188.155374540312!2d-83.0332!3d42.3149!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x883b2b0b0b0b0b0b%3A0x0!2s401+Sunset+Ave%2C+Windsor%2C+ON+N9B+3P4!5e0!3m2!1sen!2sca!4v1"
                allowfullscreen="" 
                loading="lazy"
                title="PageTurner Bookstore Location">
            </iframe>
        </div>
    </div>
</section>

<!-- Promotional Video Carousel -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Welcome to PageTurner</h2>
            <p>See what makes us special</p>
        </div>
        <div style="max-width: 800px; margin: 0 auto; position: relative;">
            <div class="video-carousel" id="videoCarousel">
                <div class="video-slide active" data-video="1">
                    <div class="video-container">
                        <video controls poster="/bookstore/uploads/images/video-poster.jpg">
                            <source src="/bookstore/uploads/videos/promotional1.mp4" type="video/mp4">
                            <source src="/bookstore/uploads/videos/promotional1.webm" type="video/webm">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                <div class="video-slide" data-video="2">
                    <div class="video-container">
                        <video controls poster="/bookstore/uploads/images/video-poster.jpg">
                            <source src="/bookstore/uploads/videos/promotional2.mp4" type="video/mp4">
                            <source src="/bookstore/uploads/videos/promotional2.webm" type="video/webm">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
                <div class="video-slide" data-video="3">
                    <div class="video-container">
                        <video controls poster="/bookstore/uploads/images/video-poster.jpg">
                            <source src="/bookstore/uploads/videos/promotional3.mp4" type="video/mp4">
                            <source src="/bookstore/uploads/videos/promotional3.webm" type="video/webm">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Arrows -->
            <button class="carousel-arrow carousel-prev" id="carouselPrev" aria-label="Previous video">
                <span class="material-icons">chevron_left</span>
            </button>
            <button class="carousel-arrow carousel-next" id="carouselNext" aria-label="Next video">
                <span class="material-icons">chevron_right</span>
            </button>
            
            <!-- Dots Indicator -->
            <div class="carousel-dots">
                <span class="dot active" data-slide="1"></span>
                <span class="dot" data-slide="2"></span>
                <span class="dot" data-slide="3"></span>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>