<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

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

    $stmt = $conn->prepare("INSERT INTO books (title, author, description, category, price_ebook, price_paperback, price_hardcover, stock_quantity, image_url, recommended, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("ssssdddisi", $title, $author, $description, $category, $price_ebook, $price_paperback, $price_hardcover, $stock_quantity, $image_url, $recommended);
    $stmt->execute();

    header("Location: manage-books.php");
    exit;
}
?>

<!-- HTML form -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <div class="container">
    <h2>Add New Book</h2>
    <form method="POST">
      <div class="mb-3"><label>Title</label><input type="text" name="title" class="form-control" required></div>
      <div class="mb-3"><label>Author</label><input type="text" name="author" class="form-control" required></div>
      <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="4" required></textarea></div>
      <div class="mb-3"><label>Category</label><input type="text" name="category" class="form-control" required></div>
      <div class="mb-3"><label>Price (eBook)</label><input type="number" name="price_ebook" class="form-control" required></div>
      <div class="mb-3"><label>Price (Paperback)</label><input type="number" name="price_paperback" class="form-control" required></div>
      <div class="mb-3"><label>Price (Hardcover)</label><input type="number" name="price_hardcover" class="form-control" required></div>
      <div class="mb-3"><label>Stock Quantity</label><input type="number" name="stock_quantity" class="form-control" required></div>
      <div class="mb-3"><label>Image URL</label><input type="text" name="image_url" class="form-control" required></div>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="recommended" id="recommended"><label class="form-check-label" for="recommended">Recommended</label></div>
      <button type="submit" class="btn btn-success">Add Book</button>
      <a href="manage-books.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>
