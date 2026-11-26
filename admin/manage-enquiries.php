<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

// Handle soft delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("UPDATE enquiries SET is_deleted = 1 WHERE enquiry_id = $id");
    header("Location: manage-enquiries.php");
    exit;
}

// Handle restore
if (isset($_GET['restore'])) {
    $id = intval($_GET['restore']);
    $conn->query("UPDATE enquiries SET is_deleted = 0 WHERE enquiry_id = $id");
    header("Location: manage-enquiries.php");
    exit;
}

// Fetch enquiries
$active_enquiries = $conn->query("SELECT * FROM enquiries WHERE is_deleted = 0 ORDER BY created_at DESC");
$deleted_enquiries = $conn->query("SELECT * FROM enquiries WHERE is_deleted = 1 ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Enquiries - Admin Panel</title>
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
        <h2>Manage Enquiries</h2>
        <!-- Removed "Back to Dashboard" button -->
      </div>

      <!-- Active Enquiries -->
      <h4>Active Enquiries</h4>
      <div class="table-responsive mb-5">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Message</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($enquiry = $active_enquiries->fetch_assoc()): ?>
              <tr>
                <td><?= $enquiry['enquiry_id'] ?></td>
                <td><?= htmlspecialchars($enquiry['name']) ?></td>
                <td><?= htmlspecialchars($enquiry['email']) ?></td>
                <td><?= htmlspecialchars($enquiry['phone']) ?></td>
                <td><?= nl2br(htmlspecialchars($enquiry['message'])) ?></td>
                <td><?= date('d M Y, h:i A', strtotime($enquiry['created_at'])) ?></td>
                <td>
                  <a href="edit-enquiry.php?id=<?= $enquiry['enquiry_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="?delete=<?= $enquiry['enquiry_id'] ?>" onclick="return confirm('Are you sure to delete this enquiry?')" class="btn btn-sm btn-danger">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- Deleted Enquiries -->
      <h4>Deleted Enquiries</h4>
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="table-secondary">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Message</th>
              <th>Deleted At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($enquiry = $deleted_enquiries->fetch_assoc()): ?>
              <tr class="table-danger">
                <td><?= $enquiry['enquiry_id'] ?></td>
                <td><?= htmlspecialchars($enquiry['name']) ?></td>
                <td><?= htmlspecialchars($enquiry['email']) ?></td>
                <td><?= htmlspecialchars($enquiry['phone']) ?></td>
                <td><?= nl2br(htmlspecialchars($enquiry['message'])) ?></td>
                <td><?= date('d M Y, h:i A', strtotime($enquiry['created_at'])) ?></td>
                <td>
                  <a href="?restore=<?= $enquiry['enquiry_id'] ?>" class="btn btn-sm btn-success">Restore</a>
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