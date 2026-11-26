<?php
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
require '../db.php';

// Get enquiry ID from URL
$enquiry_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch the enquiry
$stmt = $conn->prepare("SELECT * FROM enquiries WHERE enquiry_id = ?");
$stmt->bind_param("i", $enquiry_id);
$stmt->execute();
$result = $stmt->get_result();
$enquiry = $result->fetch_assoc();

if (!$enquiry) {
    die("Enquiry not found.");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $update = $conn->prepare("UPDATE enquiries SET name = ?, email = ?, phone = ?, message = ? WHERE enquiry_id = ?");
    $update->bind_param("ssssi", $name, $email, $phone, $message, $enquiry_id);
    $update->execute();

    header("Location: manage-enquiries.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Enquiry - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h2>Edit Enquiry</h2>
  <form method="POST" class="mt-4">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($enquiry['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($enquiry['email']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($enquiry['phone']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Message</label>
      <textarea name="message" class="form-control" rows="5" required><?= htmlspecialchars($enquiry['message']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update Enquiry</button>
    <a href="manage-enquiries.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

</body>
</html>
