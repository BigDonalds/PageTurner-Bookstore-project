<?php
/**
 * PageTurner Bookstore - Browse Books Page
 * Description: Displays all books with filtering by category and search
 */
$pageTitle = 'Browse Books';
$pageDescription = 'Browse our complete collection of books. Filter by category, search by title or author, and find your next great read.';
$pageKeywords = 'books, browse, categories, fiction, non-fiction, book catalog';
$currentPage = 'books';

require_once 'includes/header.php';

$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Get books based on filters
if (!empty($searchQuery)) {
    $books = searchBooks($searchQuery, $perPage);
    $totalBooks = count($books);
    $pageTitle = 'Search Results: ' . htmlspecialchars($searchQuery);
} elseif ($categoryId > 0) {
    $books = getBooksByCategory($categoryId, $perPage, $offset);
    $totalBooks = count($books);
} else {
    $books = getAllBooks($perPage, $offset);
    $totalBooks = getTotalBookCount();
}

$categories = getCategories();
$totalPages = ceil($totalBooks / $perPage);
?>

<!-- Breadcrumbs -->
<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Home</a>
        <span>›</span>
        <span>Books</span>
        <?php if ($categoryId > 0): ?>
            <?php foreach ($categories as $cat): ?>
                <?php if ($cat['category_id'] == $categoryId): ?>
                    <span>›</span>
                    <span><?php echo htmlspecialchars($cat['category_name']); ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($searchQuery)): ?>
            <span>›</span>
            <span>Search: <?php echo htmlspecialchars($searchQuery); ?></span>
        <?php endif; ?>
    </div>
</div>

<!-- Page Header -->
<section class="section" style="padding-bottom: 20px;">
    <div class="container">
        <div class="section-title">
            <h2>
                <?php if (!empty($searchQuery)): ?>
                    Search Results for "<?php echo htmlspecialchars($searchQuery); ?>"
                <?php elseif ($categoryId > 0): ?>
                    <?php foreach ($categories as $cat): ?>
                        <?php if ($cat['category_id'] == $categoryId): ?>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    All Books
                <?php endif; ?>
            </h2>
            <p><?php echo $totalBooks; ?> book(s) found</p>
        </div>
        
        <!-- Search and Filter -->
        <div style="max-width: 600px; margin: 0 auto;">
            <form class="search-box" action="books.php" method="GET">
                <input type="text" name="q" placeholder="Search by title, author, or ISBN..." 
                       value="<?php echo htmlspecialchars($searchQuery); ?>">
                <button type="submit"><span class="material-icons">search</span> Search</button>
            </form>
        </div>
        
        <!-- Category Filter -->
        <div style="text-align: center; margin-top: 20px;">
            <a href="books.php" class="btn btn-sm <?php echo $categoryId === 0 ? 'btn-primary' : 'btn-secondary'; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="books.php?category=<?php echo $cat['category_id']; ?>" 
                   class="btn btn-sm <?php echo $categoryId === (int)$cat['category_id'] ? 'btn-primary' : 'btn-secondary'; ?>">
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Books Grid -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="book-grid">
            <?php if (!empty($books)): ?>
                <?php foreach ($books as $book): ?>
                    <div class="book-card fade-in">
                        <?php if ($book['discount_price'] && $book['discount_price'] < $book['price']): ?>
                            <span class="badge badge-sale">Sale</span>
                        <?php endif; ?>
                        <?php if ($book['is_featured']): ?>
                            <span class="badge badge-new">Featured</span>
                        <?php endif; ?>
                        <a href="book_detail.php?id=<?php echo $book['book_id']; ?>">
                            <div class="book-image">
                                <img src="uploads/images/<?php echo htmlspecialchars($book['image_url'] ?? 'placeholder.jpg'); ?>" 
                                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                                     onerror="this.src='uploads/images/placeholder.jpg'">
                            </div>
                        </a>
                        <div class="book-info">
                            <h3 class="book-title">
                                <a href="book_detail.php?id=<?php echo $book['book_id']; ?>">
                                    <?php echo htmlspecialchars($book['title']); ?>
                                </a>
                            </h3>
                            <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                            <p class="book-author" style="font-size: 0.8rem; color: var(--text-light);">
                                <?php echo htmlspecialchars($book['category_name'] ?? ''); ?> 
                                | <?php echo htmlspecialchars($book['cover_type']); ?> 
                                | <?php echo htmlspecialchars($book['format']); ?>
                            </p>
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
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px;">
                    <p style="font-size: 1.2rem;">No books found.</p>
                    <p>Try adjusting your search or filter criteria.</p>
                    <a href="books.php" class="btn btn-primary" style="margin-top: 20px;">View All Books</a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1 && empty($searchQuery)): ?>
            <?php 
            $urlPattern = 'books.php?page=%d';
            if ($categoryId > 0) $urlPattern = 'books.php?category=' . $categoryId . '&page=%d';
            echo getPagination($page, $totalPages, $urlPattern);
            ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>