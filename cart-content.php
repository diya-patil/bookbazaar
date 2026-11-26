<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

if ($user_id) {
    $stmt = $conn->prepare("
        SELECT c.*, b.title, b.image_url,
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
        SELECT c.*, b.title, b.image_url,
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

$items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $items[] = [
        'image' => $row['image_url'],
        'title' => $row['title'],
        'format' => $row['format'],
        'quantity' => $row['quantity'],
        'price' => $row['price'],
        'subtotal' => $subtotal
    ];
}
?>

<div class="modal-header">
    <h5 class="modal-title" id="cartModalLabel">Your Cart</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<?php if (empty($items)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Format</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($item['image']) ?>" width="50" class="img-thumbnail"></td>
                    <td><?= htmlspecialchars($item['title']) ?></td>
                    <td><?= htmlspecialchars($item['format']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹<?= $item['price'] ?></td>
                    <td>₹<?= $item['subtotal'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
</div>
<div class="modal-footer">
    <h5 class="me-auto">Total: ₹<?= $total ?></h5>
    <a href="checkout.php" class="btn btn-success">Buy Now</a>
</div>
