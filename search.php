<?php
require 'db.php';

// Get search query
$query = isset($_GET['search']) ? trim($_GET['search']) : '';
$results = [];

if ($query !== '') {
    $likeQuery = "%$query%";
    $stmt = $conn->prepare("SELECT *, rating FROM books WHERE (title LIKE ? OR author LIKE ? OR category LIKE ?) LIMIT 50");
    $stmt->bind_param("sss", $likeQuery, $likeQuery, $likeQuery);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Search Results | BookBazaar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <style>
    body {
      font-family: 'Open Sans', sans-serif;
      background-color: #FAF9F6;
      color: #2E4053;
    }
    h1, h2, h3, h4 { font-family: 'Lora', serif; color: #6C4E3D; }
    .btn-primary { background-color: #A0522D; border: none; }
    .btn-primary:hover { background-color: #8B4513; }
    .book-card { width: 150px; margin-right: 10px; text-align: center; flex-shrink: 0; }
    .book-cover { width: 100%; height: 220px; object-fit: cover; border-radius: 8px; transition: transform 0.3s; }
    .book-cover:hover { transform: scale(1.05); }
    @media (max-width: 768px) {
      .book-card { width: 100px; }
      .book-cover { height: 150px; }
    }
    .rating-stars {
  color: #ffc107;
  font-size: 0.9rem;
  margin: 0.3rem 0;
  display: block;
}
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container py-5">
  <div class="mb-4 position-relative">
    <a href="index.php#searchInput" class="btn btn-outline-secondary position-absolute" style="top: 0; left: 0;">
      ← Back to Search
    </a>
    <h3 class="text-center">Search Results for "<?= htmlspecialchars($query) ?>"</h3>
  </div>

  <?php if (!empty($results)): ?>
    <div class="row mt-4">
      <?php foreach ($results as $book): ?>
        <div class="col-md-3 mb-4">
          <div class="card h-100 shadow-sm">
            <img src="<?= htmlspecialchars($book['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($book['title']) ?></h5>
              <p class="text-muted">Author: <?= htmlspecialchars($book['author']) ?></p>
              <?php include 'star-rating.php'; ?>
              <p class="small text-truncate"><?= htmlspecialchars($book['description']) ?></p>
              <p class="fw-bold text-danger">₹<?= $book['price_ebook'] ?? $book['price'] ?></p>
              <a href="book-detail.php?id=<?= $book['book_id'] ?>" class="btn btn-primary mt-auto">View Details</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-danger mt-3">No books found matching your search.</p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
