<?php
$pageTitle = 'Manage Books';

// Start session and load required files before header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

// Handle add/edit book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $price = $_POST['price'] ?? 0;
    $categoryId = $_POST['category_id'] ?? 1;
    $stock = $_POST['stock_quantity'] ?? 0;
    $description = $_POST['description'] ?? '';
    $coverType = $_POST['cover_type'] ?? 'Paperback';
    $format = $_POST['format'] ?? 'Standard';
    $isbn = $_POST['isbn'] ?? '';
    
    if ($_POST['action'] === 'add' && $pdo) {
        $stmt = $pdo->prepare("INSERT INTO books (title, author, price, category_id, stock_quantity, description, cover_type, format, isbn, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, TRUE)");
        $stmt->execute([$title, $author, $price, $categoryId, $stock, $description, $coverType, $format, $isbn]);
        $msg = 'Book added successfully!';
    } elseif ($_POST['action'] === 'edit' && isset($_POST['book_id']) && $pdo) {
        $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, price=?, category_id=?, stock_quantity=?, description=?, cover_type=?, format=?, isbn=? WHERE book_id=?");
        $stmt->execute([$title, $author, $price, $categoryId, $stock, $description, $coverType, $format, $isbn, $_POST['book_id']]);
        $msg = 'Book updated successfully!';
    }
}

// Handle delete/toggle
if (isset($_GET['delete'])) {
    $pdo && $pdo->prepare("UPDATE books SET is_active = FALSE WHERE book_id = ?")->execute([$_GET['delete']]);
    header('Location: books.php');
    exit;
}
if (isset($_GET['toggle_feature'])) {
    $book = getBookById($_GET['toggle_feature']);
    $newVal = $book['is_featured'] ? 0 : 1;
    $pdo && $pdo->prepare("UPDATE books SET is_featured = ? WHERE book_id = ?")->execute([$newVal, $_GET['toggle_feature']]);
    header('Location: books.php');
    exit;
}

$books = getAllBooks(100, 0);
$categories = getCategories();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar"><?php include 'sidebar.php'; ?></div>
    <div class="admin-content">
        <h2>Manage Books</h2>
        <?php if (isset($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
        
        <button onclick="document.getElementById('addForm').style.display='block'" class="btn btn-primary">+ Add New Book</button>
        
        <div id="addForm" style="display:none;" class="card" style="padding: 20px; margin: 20px 0;">
            <h3>Add New Book</h3>
            <form method="POST" action="books.php">
                <input type="hidden" name="action" value="add">
                <div class="form-row">
                    <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" required></div>
                    <div class="form-group"><label>Author</label><input type="text" name="author" class="form-control" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Price</label><input type="number" step="0.01" name="price" class="form-control" required></div>
                    <div class="form-group"><label>Stock</label><input type="number" name="stock_quantity" class="form-control" value="10"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Category</label><select name="category_id" class="form-control"><?php foreach ($categories as $c): ?><option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Cover Type</label><select name="cover_type" class="form-control"><option>Paperback</option><option>Hardcover</option></select></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Format</label><select name="format" class="form-control"><option>Standard</option><option>Large Print</option><option>Audio</option></select></div>
                    <div class="form-group"><label>ISBN</label><input type="text" name="isbn" class="form-control"></div>
                </div>
                <div class="form-group"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
                <button type="submit" class="btn btn-primary">Add Book</button>
            </form>
        </div>
        
        <div class="table-container">
            <table>
                <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Price</th><th>Stock</th><th>Featured</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo $book['book_id']; ?></td>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td>$<?php echo number_format($book['price'], 2); ?></td>
                            <td><?php echo $book['stock_quantity']; ?></td>
                            <td><a href="?toggle_feature=<?php echo $book['book_id']; ?>" class="btn btn-sm <?php echo $book['is_featured'] ? 'btn-primary' : 'btn-secondary'; ?>"><?php echo $book['is_featured'] ? '★' : '☆'; ?></a></td>
                            <td>
                                <a href="book_edit.php?id=<?php echo $book['book_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="?delete=<?php echo $book['book_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this book?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>