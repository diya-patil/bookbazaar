<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

$book_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    die("Book not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price_ebook = $_POST['price_ebook'];
    $price_paperback = $_POST['price_paperback'];
    $price_hardcover = $_POST['price_hardcover'];
    $stock_quantity = $_POST['stock_quantity'];
    $recommended = isset($_POST['recommended']) ? 1 : 0;
    $image_url = $_POST['image_url'];

    $update = $conn->prepare("UPDATE books SET title=?, author=?, description=?, category=?, price_ebook=?, price_paperback=?, price_hardcover=?, stock_quantity=?, image_url=?, recommended=?, updated_at=NOW() WHERE book_id=?");
    $update->bind_param("ssssdddisii", $title, $author, $description, $category, $price_ebook, $price_paperback, $price_hardcover, $stock_quantity, $image_url, $recommended, $book_id);
    $update->execute();

    header("Location: manage-books.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .compact-form .form-group {
      margin-bottom: 0.75rem;
    }
    .compact-form label {
      margin-bottom: 0.25rem;
      font-size: 0.9rem;
    }
    .compact-form .form-control, .compact-form .form-select {
      padding: 0.375rem 0.75rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body class="bg-light p-4">
  <div class="container">
    <h2 class="mb-3">Edit Book</h2>
    <form method="POST" class="compact-form">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label class="form-label">Author</label>
            <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-12">
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($book['description']) ?></textarea>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Category</label>
            <input type="text" name="category" value="<?= htmlspecialchars($book['category']) ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Image URL</label>
            <input type="text" name="image_url" value="<?= htmlspecialchars($book['image_url']) ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Stock Quantity</label>
            <input type="number" name="stock_quantity" value="<?= $book['stock_quantity'] ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Price (eBook)</label>
            <input type="number" step="0.01" name="price_ebook" value="<?= $book['price_ebook'] ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Price (Paperback)</label>
            <input type="number" step="0.01" name="price_paperback" value="<?= $book['price_paperback'] ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group">
            <label class="form-label">Price (Hardcover)</label>
            <input type="number" step="0.01" name="price_hardcover" value="<?= $book['price_hardcover'] ?>" class="form-control" required>
          </div>
        </div>
        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="recommended" <?= $book['recommended'] ? 'checked' : '' ?> id="recommended">
            <label class="form-check-label" for="recommended">Recommended</label>
          </div>
        </div>
        <div class="col-12 mt-2">
          <button type="submit" class="btn btn-primary btn-sm">Update Book</button>
          <a href="manage-books.php" class="btn btn-secondary btn-sm">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</body>
</html>