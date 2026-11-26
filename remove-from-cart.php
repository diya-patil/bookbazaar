<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

header('Content-Type: application/json'); // Add this line

$cart_id = $_GET['id'] ?? null;

if (!$cart_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing cart ID']); // Updated
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

if ($user_id) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
} else {
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ? AND session_id = ?");
    $stmt->bind_param("is", $cart_id, $session_id);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]); // Updated
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to remove item']); // Updated
}