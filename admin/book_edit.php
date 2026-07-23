<?php
$pageTitle = 'Edit Book';

// Start session and load required files before header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = getBookById($bookId);
if (!$book) { 
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="alert alert-error">Book not found.</div>'; 
    require_once __DIR__ . '/../includes/footer.php'; 
    exit; 
}

$pdo = getDBConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, price=?, discount_price=?, category_id=?, stock_quantity=?, description=?, cover_type=?, format=?, isbn=?, publisher=?, pages=?, language=? WHERE book_id=?");
    $stmt->execute([$_POST['title'], $_POST['author'], $_POST['price'], $_POST['discount_price'] ?: null, $_POST['category_id'], $_POST['stock_quantity'], $_POST['description'], $_POST['cover_type'], $_POST['format'], $_POST['isbn'], $_POST['publisher'], $_POST['pages'], $_POST['language'], $bookId]);
    $msg = 'Book updated!';
    $book = getBookById($bookId);
}

$categories = getCategories();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <div class="admin-sidebar"><?php include 'sidebar.php'; ?></div>
    <div class="admin-content">
        <h2>Edit Book: <?php echo htmlspecialchars($book['title']); ?></h2>
        <?php if (isset($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
        <div class="card" style="padding: 30px; max-width: 700px;">
            <form method="POST" action="book_edit.php?id=<?php echo $bookId; ?>">
                <div class="form-row">
                    <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>" required></div>
                    <div class="form-group"><label>Author</label><input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Price ($)</label><input type="number" step="0.01" name="price" class="form-control" value="<?php echo $book['price']; ?>" required></div>
                    <div class="form-group"><label>Discount Price ($)</label><input type="number" step="0.01" name="discount_price" class="form-control" value="<?php echo $book['discount_price']; ?>"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Category</label><select name="category_id" class="form-control"><?php foreach ($categories as $c): ?><option value="<?php echo $c['category_id']; ?>" <?php echo $c['category_id'] == $book['category_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['category_name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Stock</label><input type="number" name="stock_quantity" class="form-control" value="<?php echo $book['stock_quantity']; ?>"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Cover Type</label><select name="cover_type" class="form-control"><option <?php echo $book['cover_type'] === 'Paperback' ? 'selected' : ''; ?>>Paperback</option><option <?php echo $book['cover_type'] === 'Hardcover' ? 'selected' : ''; ?>>Hardcover</option></select></div>
                    <div class="form-group"><label>Format</label><select name="format" class="form-control"><option <?php echo $book['format'] === 'Standard' ? 'selected' : ''; ?>>Standard</option><option <?php echo $book['format'] === 'Large Print' ? 'selected' : ''; ?>>Large Print</option><option <?php echo $book['format'] === 'Audio' ? 'selected' : ''; ?>>Audio</option></select></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>ISBN</label><input type="text" name="isbn" class="form-control" value="<?php echo htmlspecialchars($book['isbn'] ?? ''); ?>"></div>
                    <div class="form-group"><label>Publisher</label><input type="text" name="publisher" class="form-control" value="<?php echo htmlspecialchars($book['publisher'] ?? ''); ?>"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Pages</label><input type="number" name="pages" class="form-control" value="<?php echo $book['pages']; ?>"></div>
                    <div class="form-group"><label>Language</label><input type="text" name="language" class="form-control" value="<?php echo htmlspecialchars($book['language'] ?? 'English'); ?>"></div>
                </div>
                <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars($book['description']); ?></textarea></div>
                <button type="submit" class="btn btn-primary">Update Book</button>
                <a href="books.php" class="btn btn-secondary">Back to Books</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>