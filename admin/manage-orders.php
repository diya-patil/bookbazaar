<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

// Fetch all orders
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");

// Function to get order items with book names
function getOrderItems($orderId, $conn) {
    $stmt = $conn->prepare("
        SELECT oi.*, b.title 
        FROM order_items oi
        JOIN books b ON oi.book_id = b.book_id
        WHERE oi.order_id = ?
    ");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    return $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Orders - Admin Panel</title>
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
  <script>
    function toggleDetails(orderId) {
      const row = document.getElementById("details-" + orderId);
      row.classList.toggle("d-none");
    }
  </script>
</head>
<body>
  <?php include 'sidebar.php'; ?>
  
  <div class="main-content">
    <div class="container mt-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Orders</h2>
        <!-- Removed "Back to Dashboard" button -->
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Date</th>
              <th>View</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($order = $orders->fetch_assoc()): ?>
              <tr>
                <td><?= $order['order_id'] ?></td>
                <td><?= htmlspecialchars($order['name']) ?></td>
                <td><?= htmlspecialchars($order['email']) ?></td>
                <td><?= htmlspecialchars($order['phone']) ?></td>
                <td>₹<?= $order['total_amount'] ?></td>
                <td><?= htmlspecialchars($order['payment_method']) ?></td>
                <td><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></td>
                <td><button class="btn btn-info btn-sm" onclick="toggleDetails(<?= $order['order_id'] ?>)">View</button></td>
              </tr>
              <tr id="details-<?= $order['order_id'] ?>" class="d-none bg-white">
                <td colspan="8">
                  <strong>Items:</strong>
                  <ul>
                    <?php
                      $items = getOrderItems($order['order_id'], $conn);
                      while ($item = $items->fetch_assoc()):
                    ?>
                      <li>
                        <?= htmlspecialchars($item['title']) ?> (<?= $item['format'] ?>) - Qty: <?= $item['quantity'] ?> - ₹<?= $item['price'] ?>
                      </li>
                    <?php endwhile; ?>
                  </ul>
                  <strong>Address:</strong><br>
                  <?= htmlspecialchars($order['address']) ?>,
                  <?= htmlspecialchars($order['city']) ?>,
                  <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?>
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