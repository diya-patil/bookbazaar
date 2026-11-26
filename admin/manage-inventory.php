<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

// Check for success message
$success = isset($_GET['success']) ? $_GET['success'] : false;

// Fetch physical books only (paperback or hardcover)
$sql = "SELECT * FROM books 
        WHERE (price_paperback > 0 OR price_hardcover > 0) 
        ORDER BY title ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inventory Management - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
        background-color: #f8f9fa;
        padding-left: 250px;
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
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1100;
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
        <h2>Inventory Management</h2>
      </div>

      <!-- Toast Notification -->
      <div class="toast-container">
        <div id="successToast" class="toast align-items-center text-white bg-success" role="alert" aria-live="assertive" aria-atomic="true">
          <div class="d-flex">
            <div class="toast-body">
              <i class="bi bi-check-circle-fill me-2"></i> Stock updated successfully!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Image</th>
              <th>Title</th>
              <th>Format</th>
              <th>Stock</th>
              <th>Update Stock</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($book = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $book['book_id'] ?></td>
                  <td><img src="../<?= htmlspecialchars($book['image_url']) ?>" alt="Cover" width="50"></td>
                  <td><?= htmlspecialchars($book['title']) ?></td>
                  <td>
                    <?php
                      if ($book['price_paperback'] > 0 && $book['price_hardcover'] > 0) {
                        echo 'Paperback, Hardcover';
                      } elseif ($book['price_paperback'] > 0) {
                        echo 'Paperback';
                      } elseif ($book['price_hardcover'] > 0) {
                        echo 'Hardcover';
                      } else {
                        echo '-';
                      }
                    ?>
                  </td>
                  <td><?= $book['stock_quantity'] ?></td>
                  <td>
                    <form action="update-stock.php" method="POST" class="d-flex">
                      <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                      <input type="number" name="stock_quantity" class="form-control me-2" min="0" value="<?= $book['stock_quantity'] ?>" required>
                      <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">No physical books found in inventory.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Show toast if success parameter is present
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      const success = urlParams.get('success');
      
      if (success) {
        const toast = new bootstrap.Toast(document.getElementById('successToast'));
        toast.show();
        
        // Remove the success parameter from URL without reloading
        history.replaceState(null, '', window.location.pathname);
      }
    });
  </script>
</body>
</html>