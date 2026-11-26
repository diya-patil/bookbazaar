<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}
require '../db.php';

// Fetch report data
$orderStats = $conn->query("SELECT COUNT(*) as total_orders, SUM(total_amount) as total_revenue FROM orders")->fetch_assoc();
$formatStats = $conn->query("SELECT format, SUM(quantity) as total_sold FROM order_items GROUP BY format");
$formats = ['ebook' => 0, 'paperback' => 0, 'hardcover' => 0];
while ($row = $formatStats->fetch_assoc()) {
    $formats[$row['format']] = $row['total_sold'];
}
$topBooks = $conn->query("SELECT b.title, SUM(oi.quantity) as sold FROM order_items oi JOIN books b ON oi.book_id = b.book_id GROUP BY b.title ORDER BY sold DESC LIMIT 5");
$paymentStats = $conn->query("SELECT payment_method, COUNT(*) as count FROM orders GROUP BY payment_method");
$lowStock = $conn->query("SELECT * FROM books WHERE (price_paperback > 0 OR price_hardcover > 0) AND stock_quantity < 5 ORDER BY stock_quantity ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - BookBazaar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 250px;
      min-height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background: #343a40;
      color: white;
      transition: all 0.3s;
      z-index: 1000;
    }
    .main-content {
      margin-left: 250px;
      padding: 20px;
      width: calc(100% - 250px);
    }
    .dashboard-card {
      transition: transform 0.2s ease;
    }
    .dashboard-card:hover {
      transform: scale(1.02);
    }
    .card-icon {
      font-size: 2.5rem;
      color: #fff;
      padding: 15px;
      border-radius: 0.5rem 0.5rem 0 0;
    }
    .book { background-color: #6c757d; }
    .user { background-color: #0d6efd; }
    .order { background-color: #198754; }
    .inventory { background-color: #ffc107; color: black; }
    .contact { background-color: #20c997; }
    .enquiry { background-color: #fd7e14; }
    .admin { background-color: #dc3545; }
    @media (max-width: 768px) {
      .sidebar {
        margin-left: -250px;
      }
      .sidebar.active {
        margin-left: 0;
      }
      .main-content {
        width: 100%;
        margin-left: 0;
      }
    }
  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📊 Admin Dashboard</h2>
        <button class="btn btn-dark d-md-none" id="sidebarToggle">
          <i class="bi bi-list"></i>
        </button>
      </div>

      <!-- Reports Section -->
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

      <div class="row g-4">
        <div class="col-md-6">
          <div class="card mb-4">
            <div class="card-body">
              <h4 class="card-title">Top Selling Books</h4>
              <ul class="list-group">
                <?php while ($row = $topBooks->fetch_assoc()): ?>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= htmlspecialchars($row['title']) ?>
                    <span class="badge bg-primary rounded-pill"><?= $row['sold'] ?> sold</span>
                  </li>
                <?php endwhile; ?>
              </ul>
            </div>
          </div>

          <div class="card mb-4">
            <div class="card-body">
              <h4 class="card-title">Orders by Payment Method</h4>
              <ul class="list-group">
                <?php while ($row = $paymentStats->fetch_assoc()): ?>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= ucfirst($row['payment_method']) ?>
                    <span class="badge bg-secondary rounded-pill"><?= $row['count'] ?></span>
                  </li>
                <?php endwhile; ?>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card mb-4">
            <div class="card-body">
              <h4 class="card-title">Low Stock Books (less than 5)</h4>
              <div class="table-responsive">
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
        </div>
      </div>

      <!-- Management Cards --
      <h3 class="mt-5 mb-4">Quick Access</h3>
      <div class="row g-4">
        <div class="col-md-4">
          <a href="manage-books.php" class="text-decoration-none text-dark">
            <div class="card dashboard-card shadow-sm">
              <div class="card-icon book"><i class="bi bi-book-fill"></i></div>
              <div class="card-body">
                <h5 class="card-title">Book Management</h5>
                <p class="card-text">Add, edit or delete books.</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-md-4">
          <a href="manage-users.php" class="text-decoration-none text-dark">
            <div class="card dashboard-card shadow-sm">
              <div class="card-icon user"><i class="bi bi-people-fill"></i></div>
              <div class="card-body">
                <h5 class="card-title">User Management</h5>
                <p class="card-text">View and manage registered users.</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-md-4">
          <a href="manage-orders.php" class="text-decoration-none text-dark">
            <div class="card dashboard-card shadow-sm">
              <div class="card-icon order"><i class="bi bi-basket-fill"></i></div>
              <div class="card-body">
                <h5 class="card-title">Order Management</h5>
                <p class="card-text">Track and process book orders.</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-md-4">
          <a href="manage-inventory.php" class="text-decoration-none text-dark">
            <div class="card dashboard-card shadow-sm">
              <div class="card-icon inventory"><i class="bi bi-box-seam"></i></div>
              <div class="card-body">
                <h5 class="card-title">Inventory</h5>
                <p class="card-text">Manage physical book stock.</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-md-4">
          <a href="manage-contacts.php" class="text-decoration-none text-dark">
            <div class="card dashboard-card shadow-sm">
              <div class="card-icon contact"><i class="bi bi-envelope-fill"></i></div>
              <div class="card-body">
                <h5 class="card-title">Contact</h5>
                <p class="card-text">Messages from contact form.</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-md-4">
          <a href="manage-enquiries.php" class="text-decoration-none text-dark">
            <div class="card dashboard-card shadow-sm">
              <div class="card-icon enquiry"><i class="bi bi-question-circle-fill"></i></div>
              <div class="card-body">
                <h5 class="card-title">Enquiries</h5>
                <p class="card-text">Entries from enquiry modal.</p>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>-->

  <script>
    // Toggle sidebar on mobile
    document.getElementById('sidebarToggle').addEventListener('click', function() {
      document.querySelector('.sidebar').classList.toggle('active');
    });
  </script>
</body>
</html>