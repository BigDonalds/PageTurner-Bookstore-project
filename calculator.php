<?php
/**
 * PageTurner Bookstore - Price Calculator Page
 * Description: Dynamic HTML form for calculating book prices with options
 */
$pageTitle = 'Price Calculator';
$pageDescription = 'Calculate the price of any book with your preferred cover type, format, and quantity.';
$pageKeywords = 'book price calculator, book cost, estimate, pricing tool';
$currentPage = 'calculator';

require_once 'includes/header.php';

$books = getAllBooks(100, 0);
?>

<!-- Breadcrumbs -->
<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Home</a>
        <span>›</span>
        <span>Price Calculator</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Book Price Calculator</h2>
            <p>Get an instant price quote for any book with your preferred options</p>
        </div>
        
        <div class="calculator-form fade-in">
            <form onsubmit="event.preventDefault(); calculateQuote();">
                <div class="form-group">
                    <label for="book_select">Select a Book</label>
                    <select id="book_select" class="form-control" onchange="calculateQuote()">
                        <option value="">-- Select a book --</option>
                        <?php foreach ($books as $book): ?>
                            <option value="<?php echo $book['book_id']; ?>" 
                                    data-price="<?php echo $book['discount_price'] ?: $book['price']; ?>"
                                    data-title="<?php echo htmlspecialchars($book['title']); ?>">
                                <?php echo htmlspecialchars($book['title']); ?> - $<?php echo number_format($book['discount_price'] ?: $book['price'], 2); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="cover_type">Cover Type</label>
                        <select id="cover_type" class="form-control" onchange="calculateQuote()">
                            <option value="Paperback">Paperback ($0.00)</option>
                            <option value="Hardcover">Hardcover (+$5.00)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="format">Format</label>
                        <select id="format" class="form-control" onchange="calculateQuote()">
                            <option value="Standard">Standard ($0.00)</option>
                            <option value="Large Print">Large Print (+$3.00)</option>
                            <option value="Audio">Audio (+$8.00)</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="quote_quantity">Quantity</label>
                    <input type="number" id="quote_quantity" class="form-control" value="1" min="1" max="100" onchange="calculateQuote()">
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Calculate Price</button>
            </form>
            
            <div id="quote_result" style="display: none; margin-top: 20px;"></div>
        </div>
    </div>
</section>

<!-- How to Use Section -->
<section class="section" style="background: var(--bg-tertiary);">
    <div class="container">
        <div class="section-title">
            <h2>How to Use the Calculator</h2>
        </div>
        <div class="features-grid" style="max-width: 800px; margin: 0 auto;">
            <div class="feature-card">
                <div class="feature-icon"><span class="material-icons">library_books</span></div>
                <h3>Select a Book</h3>
                <p>Choose from our catalog of 20+ books with different base prices.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><span class="material-icons">tune</span></div>
                <h3>Choose Options</h3>
                <p>Select cover type (Paperback/Hardcover) and format (Standard/Large Print/Audio).</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><span class="material-icons">exposure</span></div>
                <h3>Set Quantity</h3>
                <p>Enter the number of copies you want and get the total with tax.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>