<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) { echo json_encode([]); exit; }

$stmt = $pdo->prepare("SELECT book_id, title, author FROM books WHERE is_active = TRUE AND (title LIKE ? OR author LIKE ?) LIMIT 5");
$searchTerm = '%' . $query . '%';
$stmt->execute([$searchTerm, $searchTerm]);
echo json_encode($stmt->fetchAll());