<?php
$pageTitle = 'Page Not Found';
require_once 'includes/header.php';
?>
<div class="container" style="text-align: center; padding: 100px 20px;">
    <h1 style="font-size: 6rem; color: var(--accent-primary);">404</h1>
    <h2>Page Not Found</h2>
    <p>The page you're looking for doesn't exist or has been moved.</p>
    <a href="index.php" class="btn btn-primary" style="margin-top: 20px;">Go Home</a>
    <a href="books.php" class="btn btn-secondary" style="margin-top: 20px; margin-left: 10px;">Browse Books</a>
</div>
<?php require_once 'includes/footer.php'; ?>