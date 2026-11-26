<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

if ($user_id) {
    $stmt = $conn->prepare("
        SELECT c.cart_id, c.book_id, c.format, c.quantity, b.title,
               CASE c.format
                 WHEN 'ebook' THEN b.price_ebook
                 WHEN 'paperback' THEN b.price_paperback
                 WHEN 'hardcover' THEN b.price_hardcover
                 ELSE b.price
               END AS price
        FROM cart c
        JOIN books b ON c.book_id = b.book_id
        WHERE c.user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
} else {
    $stmt = $conn->prepare("
        SELECT c.cart_id, c.book_id, c.format, c.quantity, b.title,
               CASE c.format
                 WHEN 'ebook' THEN b.price_ebook
                 WHEN 'paperback' THEN b.price_paperback
                 WHEN 'hardcover' THEN b.price_hardcover
                 ELSE b.price
               END AS price
        FROM cart c
        JOIN books b ON c.book_id = b.book_id
        WHERE c.session_id = ?
    ");
    $stmt->bind_param("s", $session_id);
}

$stmt->execute();
$result = $stmt->get_result();
$items = $result->fetch_all(MYSQLI_ASSOC);

header('Content-Type: application/json');
echo json_encode($items);