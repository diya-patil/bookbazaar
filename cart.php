<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}require_once 'db.php';

// get user_id or session_id
$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

// fetch cart items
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

$cart_items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Cart - BookBazaar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container py-5">
  <h2 class="mb-4" style="color:#6C4E3D;">My Cart</h2>

  <?php if (empty($cart_items)) : ?>
    <div class="alert alert-info">Your cart is empty.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Format</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($cart_items as $item): ?>
          <tr>
            <td>
              <img src="<?= htmlspecialchars($item['image_url']) ?>" width="80" class="img-thumbnail">
            </td>
            <td><?= htmlspecialchars($item['title']) ?></td>
            <td><?= htmlspecialchars($item['format']) ?></td>
            <td>₹<?= $item['price'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>₹<?= $item['subtotal'] ?></td>
            <td>
              <form method="post" action="remove-from-cart.php">
                <input type="hidden" name="book_id" value="<?= $item['book_id'] ?>">
                <input type="hidden" name="format" value="<?= $item['format'] ?>">
                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="text-end">
      <h4>Total: ₹<?= $total ?></h4>
      <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
