<?php
require 'db.php';

// Get genre from URL
$genre = $_GET['name'] ?? '';
if (empty($genre)) {
    die("No genre specified.");
}

// Get search query if submitted
$query = $_GET['query'] ?? '';
$search_active = !empty($query);

// Fetch books based on genre and search query
if ($search_active) {
    $stmt = $conn->prepare("
        SELECT book_id, title, author, price, price_ebook, image_url, rating 
        FROM books
        WHERE category = ?
          AND format = 'ebook'
          AND (title LIKE ? OR author LIKE ?)
        LIMIT 20
    ");
    $likeQuery = "%$query%";
    $stmt->bind_param("sss", $genre, $likeQuery, $likeQuery);
} else {
    $stmt = $conn->prepare("
        SELECT book_id, title, author, price, price_ebook, image_url, rating 
        FROM books
        WHERE category = ?
          AND format = 'ebook'
        LIMIT 20
    ");
    $stmt->bind_param("s", $genre);
}

$stmt->execute();
$result = $stmt->get_result();

$books = [];
while ($row = $result->fetch_assoc()) {
    $books[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($genre) ?> Books - BookBazaar</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">

  <style>
    .book-card {
      transition: transform 0.3s;
    }
    .book-card:hover {
      transform: scale(1.03);
    }
    .card-img-container {
      height: 270px;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #fdfdfd;
      overflow: hidden;
    }
    .card-img-container img {
      max-height: 100%;
      max-width: 100%;
      object-fit: contain;
    }
    .rating-stars {
  color: #ffc107;
  font-size: 0.8rem;
  margin: 0.2rem 0;
  display: inline-block;
}
  </style>
</head>
<body>
  <?php include 'header.php'; ?>

  <section class="py-5" style="background-color:#f4f4f4;">
    <div class="container">
      <h2 class="mb-4 text-center" style="color:#6C4E3D;"><?= htmlspecialchars($genre) ?> Books</h2>

      <!-- Search bar -->
      <form action="" method="get" class="d-flex justify-content-center mb-4">
        <input type="hidden" name="name" value="<?= htmlspecialchars($genre) ?>">
        <input 
          type="text" 
          name="query" 
          class="form-control me-2" 
          placeholder="Search within <?= htmlspecialchars($genre) ?> genre"
          value="<?= htmlspecialchars($query) ?>"
          style="max-width: 400px;"
        >
        <button type="submit" class="btn" style="background-color:#6C4E3D; color:#fff;">
          <i class="bi bi-search"></i> Search
        </button>
      </form>

      <?php if ($search_active): ?>
        <h4 class="text-center mb-4">Search Results for "<?= htmlspecialchars($query) ?>"</h4>
      <?php endif; ?>

      <div class="row g-3 justify-content-center">
        <?php if (count($books) > 0): ?>
          <?php foreach ($books as $book): ?>
            <div class="col-6 col-md-4 col-lg-3">
              <a href="book-detail.php?id=<?= $book['book_id'] ?>" style="text-decoration:none; color:inherit;">
                <div class="card shadow-sm book-card h-100 d-flex flex-column">
                  <div class="card-img-container">
                    <img src="<?= htmlspecialchars($book['image_url']) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
                  </div>
                  <div class="card-body text-center flex-grow-1">
                    <h6 class="card-title mb-1"><?= htmlspecialchars($book['title']) ?></h6>
                    <small class="text-muted"><?= htmlspecialchars($book['author']) ?></small><br>
                    <?php include 'star-rating.php'; ?>
                    <span style="color:#b12704;">₹<?= $book['price_ebook'] ?? $book['price'] ?></span>
                  </div>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12 text-center">
            <p>No books found<?= $search_active ? ' for your search.' : ' in this genre.' ?></p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
