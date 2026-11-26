<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'];
    $stock_quantity = $_POST['stock_quantity'];

    // Validate inputs
    if (!is_numeric($book_id) || !is_numeric($stock_quantity) || $stock_quantity < 0) {
        header("Location: manage-inventory.php?error=invalid_input");
        exit;
    }

    // Update stock in database
    $stmt = $conn->prepare("UPDATE books SET stock_quantity = ? WHERE book_id = ?");
    $stmt->bind_param("ii", $stock_quantity, $book_id);
    
    if ($stmt->execute()) {
        header("Location: manage-inventory.php?success=true");
    } else {
        header("Location: manage-inventory.php?error=update_failed");
    }
    exit;
} else {
    header("Location: manage-inventory.php");
    exit;
}
?>