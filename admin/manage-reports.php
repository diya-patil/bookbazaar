<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

// Total Orders and Revenue
$orderStats = $conn->query("SELECT COUNT(*) as total_orders, SUM(total_amount) as total_revenue FROM orders")->fetch_assoc();

// Books Sold by Format
$formatStats = $conn->query("SELECT format, SUM(quantity) as total_sold FROM order_items GROUP BY format");
$formats = ['ebook' => 0, 'paperback' => 0, 'hardcover' => 0];
while ($row = $formatStats->fetch_assoc()) {
    $formats[$row['format']] = $row['total_sold'];
}

// Top Selling Books
$topBooks = $conn->query("SELECT b.title, SUM(oi.quantity) as sold FROM order_items oi JOIN books b ON oi.book_id = b.book_id GROUP BY b.title ORDER BY sold DESC LIMIT 5");

// Orders by Payment Method
$paymentStats = $conn->query("SELECT payment_method, COUNT(*) as count FROM orders GROUP BY payment_method");

// Low Stock Alerts
$lowStock = $conn->query("SELECT * FROM books WHERE (price_paperback > 0 OR price_hardcover > 0) AND stock_quantity < 5 ORDER BY stock_quantity ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reports & Analytics - Admin Panel</title>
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
        <h2>Reports & Analytics</h2>
        <!-- Removed "Back to Dashboard" button -->
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="card text-white bg-primary">
            <div class="card-body">
              <h5 class="card-title">Total Orders</h5>
              <p class="card-text fs-4"><?= $orderStats['total_orders'] ?? 0 ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-white bg-success">
            <div class="card-body">
              <h5 class="card-title">Total Revenue</h5>
              <p class="card-text fs-4">₹<?= number_format($orderStats['total_revenue'] ?? 0) ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card bg-light">
            <div class="card-body">
              <h5 class="card-title">eBooks Sold</h5>
              <p class="card-text fs-5"><?= $formats['ebook'] ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card bg-light">
            <div class="card-body">
              <h5 class="card-title">Physical Books Sold</h5>
              <p class="card-text fs-6">Paperback: <?= $formats['paperback'] ?><br>Hardcover: <?= $formats['hardcover'] ?></p>
            </div>
          </div>
        </div>
      </div>

      <div class="mb-4">
        <h4>Top Selling Books</h4>
        <ul class="list-group">
          <?php while ($row = $topBooks->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <?= htmlspecialchars($row['title']) ?>
              <span class="badge bg-primary rounded-pill"><?= $row['sold'] ?> sold</span>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>

      <div class="mb-4">
        <h4>Orders by Payment Method</h4>
        <ul class="list-group">
          <?php while ($row = $paymentStats->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <?= ucfirst($row['payment_method']) ?>
              <span class="badge bg-secondary rounded-pill"><?= $row['count'] ?></span>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>

      <div class="mb-5">
        <h4>Low Stock Books (less than 5)</h4>
        <table class="table table-bordered">
          <thead class="table-warning">
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Stock</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($book = $lowStock->fetch_assoc()): ?>
              <tr>
                <td><?= $book['book_id'] ?></td>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= $book['stock_quantity'] ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>