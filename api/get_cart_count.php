<?php
/**
 * API endpoint to get cart count
 * Returns JSON with cart item count
 */

session_start();
require_once '../includes/functions.php';

header('Content-Type: application/json');

$cartCount = getCartCount();

echo json_encode(['count' => $cartCount]);
?>