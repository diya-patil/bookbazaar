<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php'; // Adjust path if needed

$result = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Books - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
        background-color: #f8f9fa;
        padding-left: 250px; /* Changed from margin-left to padding-left */
    }
    .main-content {
        padding: 20px;
        width: 100%;
    }
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        width: 250px;
        z-index: 1000;
        overflow-y: auto;
    }
    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.8);
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        color: white;
        background: rgba(255, 255, 255, 0.1);
    }
    @media (max-width: 768px) {
        body {
            padding-left: 0;
        }
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        .sidebar.active {
            transform: translateX(0);
        }
    }
</style>
</head>
<body>
  <?php include 'sidebar.php'; ?>
  
  <div class="main-content">
    <div class="container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Books</h2>
        <!-- Removed "Back to Dashboard" button -->
      </div>

      <div class="mb-3">
        <a href="add-book.php" class="btn btn-success">+ Add New Book</a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Image</th>
              <th>Title</th>
              <th>Author</th>
              <th>Category</th>
              <th>Stock</th>
              <th>Price (eBook)</th>
              <th>Price (Paperback)</th>
              <th>Price (Hardcover)</th>
              <th>Recommended</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($book = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $book['book_id'] ?></td>
                <td><img src="../<?= htmlspecialchars($book['image_url']) ?>" alt="Cover" width="50"></td>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><?= htmlspecialchars($book['category']) ?></td>
                <td><?= $book['stock_quantity'] ?></td>
                <td>₹<?= $book['price_ebook'] ?></td>
                <td>₹<?= $book['price_paperback'] ?></td>
                <td>₹<?= $book['price_hardcover'] ?></td>
                <td><?= $book['recommended'] ? 'Yes' : 'No' ?></td>
                <td>
                  <a href="edit-book.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="delete-book.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this book?')">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>