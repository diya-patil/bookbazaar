<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

$book_id = $_POST['book_id'] ?? 0;
$format = $_POST['format'] ?? '';
$quantity = 1;

if (!$book_id || !$format) {
    http_response_code(400);
    echo "Missing book ID or format.";
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

// check if book already in cart
if ($user_id) {
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND book_id = ? AND format = ?");
    $stmt->bind_param("iis", $user_id, $book_id, $format);
} else {
    $stmt = $conn->prepare("SELECT * FROM cart WHERE session_id = ? AND book_id = ? AND format = ?");
    $stmt->bind_param("sis", $session_id, $book_id, $format);
}
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // update quantity
    $row = $result->fetch_assoc();
    $newQty = $row['quantity'] + 1;

    if ($user_id) {
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND book_id = ? AND format = ?");
        $update->bind_param("iiis", $newQty, $user_id, $book_id, $format);
    } else {
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE session_id = ? AND book_id = ? AND format = ?");
        $update->bind_param("isis", $newQty, $session_id, $book_id, $format);
    }
    $update->execute();
} else {
    // insert new item
    if ($user_id) {
        $insert = $conn->prepare("INSERT INTO cart (user_id, book_id, format, quantity) VALUES (?, ?, ?, ?)");
        $insert->bind_param("iisi", $user_id, $book_id, $format, $quantity);
    } else {
        $insert = $conn->prepare("INSERT INTO cart (session_id, book_id, format, quantity) VALUES (?, ?, ?, ?)");
        $insert->bind_param("sisi", $session_id, $book_id, $format, $quantity);
    }
    $insert->execute();
}

http_response_code(200);
echo "Added to cart";
