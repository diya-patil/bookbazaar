<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

// Active and Deleted messages
$activeMessages = $conn->query("SELECT * FROM contact_messages WHERE is_deleted = 0 ORDER BY submitted_at DESC");
$deletedMessages = $conn->query("SELECT * FROM contact_messages WHERE is_deleted = 1 ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Contact Messages</title>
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
        <h2>Manage Contact Messages</h2>
        <!-- Removed "Back to Dashboard" button -->
      </div>

      <!-- Active messages -->
      <h4>Active Messages</h4>
      <div class="table-responsive mb-5">
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Submitted At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $activeMessages->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                <td><?= date('d M Y, h:i A', strtotime($row['submitted_at'])) ?></td>
                <td>
                  <a href="delete-contact.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- Deleted messages -->
      <h4>Deleted Messages</h4>
      <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
          <thead class="table-secondary">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Submitted At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $deletedMessages->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                <td><?= date('d M Y, h:i A', strtotime($row['submitted_at'])) ?></td>
                <td>
                  <a href="restore-contact.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Restore</a>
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