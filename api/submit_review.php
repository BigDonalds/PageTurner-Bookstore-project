<?php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to submit a review.']);
    exit;
}

$bookId = (int)($_POST['book_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
$reviewText = trim($_POST['review_text'] ?? '');

if ($bookId <= 0 || $rating < 1 || $rating > 5 || empty($reviewText)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) { echo json_encode(['success' => false, 'message' => 'Database error.']); exit; }

try {
    $stmt = $pdo->prepare("INSERT INTO reviews (book_id, user_id, rating, review_text, is_approved) VALUES (?, ?, ?, ?, TRUE)");
    $stmt->execute([$bookId, $_SESSION['user_id'], $rating, $reviewText]);
    
    // Update book rating
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM reviews WHERE book_id = ? AND is_approved = TRUE");
    $stmt->execute([$bookId]);
    $data = $stmt->fetch();
    
    $stmt = $pdo->prepare("UPDATE books SET rating = ?, review_count = ? WHERE book_id = ?");
    $stmt->execute([round($data['avg_rating'], 2), $data['count'], $bookId]);
    
    echo json_encode(['success' => true, 'message' => 'Review submitted!']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error submitting review.']);
}