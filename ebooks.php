<?php
require 'db.php';

// check if search was submitted
$query = $_GET['query'] ?? '';

if (!empty($query)) {
    $likeQuery = "%$query%";
    $stmt = $conn->prepare("
        SELECT book_id, title, author, price, price_ebook, image_url, rating  
        FROM books 
        WHERE format = 'ebook' AND (title LIKE ? OR author LIKE ? OR category LIKE ?)
    ");
    $stmt->bind_param("sss", $likeQuery, $likeQuery, $likeQuery);
} else {
    $stmt = $conn->prepare("SELECT book_id, title, author, price, price_ebook, image_url, rating  
                            FROM books 
                            WHERE format = 'ebook'");
}

$stmt->execute();
$result = $stmt->get_result();
$ebooks = [];
while ($row = $result->fetch_assoc()) {
    $ebooks[] = $row;
}
$search_active = !empty($query);
?>

<?php
// get recommended ebooks
$recommended_stmt = $conn->prepare("SELECT * FROM books WHERE recommended = 1 LIMIT 10");
$recommended_stmt->execute();
$recommended_result = $recommended_stmt->get_result();
$recommended_books = [];
while ($row = $recommended_result->fetch_assoc()) {
    $recommended_books[] = $row;
}
// get fantasy ebooks
$fantasy_stmt = $conn->prepare("SELECT book_id, title, author, price, price_ebook, image_url, rating 
                                FROM books 
                                WHERE category = 'Fantasy' 
                                  AND format = 'ebook' 
                                LIMIT 10");
$fantasy_stmt->execute();
$fantasy_result = $fantasy_stmt->get_result();
$fantasy_books = [];
while ($row = $fantasy_result->fetch_assoc()) {
    $fantasy_books[] = $row;
}
// get romance ebooks
$romance_stmt = $conn->prepare("SELECT book_id, title, author, price, price_ebook, image_url, rating 
                                FROM books 
                                WHERE category = 'Romance' 
                                  AND format = 'ebook' 
                                LIMIT 10");
$romance_stmt->execute();
$romance_result = $romance_stmt->get_result();
$romance_books = [];
while ($row = $romance_result->fetch_assoc()) {
    $romance_books[] = $row;
}
// get classic literature ebooks
$classic_stmt = $conn->prepare("SELECT book_id, title, author, price, price_ebook, image_url, rating 
                                FROM books 
                                WHERE category = 'Classic Literature' 
                                  AND format = 'ebook' 
                                LIMIT 10");
$classic_stmt->execute();
$classic_result = $classic_stmt->get_result();
$classic_books = [];
while ($row = $classic_result->fetch_assoc()) {
    $classic_books[] = $row;
}
// get children's books
$children_stmt = $conn->prepare("SELECT book_id, title, author, price, price_ebook, image_url, rating 
                                 FROM books 
                                 WHERE category = 'Children' 
                                   AND format = 'ebook' 
                                 LIMIT 10");
$children_stmt->execute();
$children_result = $children_stmt->get_result();
$children_books = [];
while ($row = $children_result->fetch_assoc()) {
    $children_books[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse eBooks - BookBazaar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">

  <style>
    .book-cover {
  height: 220px;
  width: 150px;
  object-fit: cover;
  border-radius: 8px;
  margin-right: 10px;
  transition: transform 0.3s;
}
    .book-cover:hover {
      transform: scale(1.05);
    }
    @media (max-width: 768px) {
      .book-cover {
        width: 100px;
        height: 150px;
      }
    }
    .hero-section {
  background: linear-gradient(rgba(108, 78, 61, 0.8), rgba(108, 78, 61, 0.8)),
    url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80')
      center/cover no-repeat;
  color: white;
  padding: 100px 0;
  text-align: center;
}
.hero-section h1 {
  font-size: 3rem;
  margin-bottom: 1rem;
}
.card {
  height: 340px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  border-radius: 8px;
  overflow: hidden;
}
.card-img-top {
  height: 220px;
  width: 100%;
  object-fit: cover;
}
.card-body {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 120px;
  padding: 10px;
  overflow: hidden;
}
.card-title {
  font-size: 1rem;
  line-height: 1.2;
  min-height: 40px;
  overflow: hidden;
  text-overflow: ellipsis;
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

<!-- Hero -->
<section class="hero-section">
  <div class="container">
    <h1>Browse Books</h1>
    <p class="lead">Discover, buy, and download your next great read instantly</p>
  </div>
</section>

<section class="py-4" style="background-color: #fff8f5;">
  <div class="container">
    <form action="ebooks.php" method="get" class="d-flex justify-content-center">
      <input 
        type="text" 
        name="query" 
        class="form-control me-2" 
        placeholder="Search by title or author"
        aria-label="Search books"
        style="max-width: 400px;"
        value="<?= htmlspecialchars($_GET['query'] ?? '') ?>"
      >
      <button 
        type="submit" 
        class="btn"
        style="background-color: #6C4E3D; color: #fff;"
      >
        <i class="bi bi-search"></i> Search
      </button>
    </form>
  </div>
</section>

<?php if ($search_active): ?>
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Search Results for "<?= htmlspecialchars($query) ?>"</h2>
    <div class="row">
      <?php if (count($ebooks) > 0): ?>
        <?php foreach ($ebooks as $book): ?>
          <div class="col-md-3 mb-4">
  <div class="card h-100 shadow-sm">
    <div class="d-flex justify-content-center mt-3">
      <img src="<?= htmlspecialchars($book['image_url']) ?>" class="book-cover" alt="<?= htmlspecialchars($book['title']) ?>">
    </div>
    <div class="card-body text-center p-2">
      <h6 class="card-title"><?= htmlspecialchars($book['title']) ?></h6>
      <small><?= htmlspecialchars($book['author']) ?></small><br>
        <?php include 'star-rating.php'; ?>
      <strong class="text-danger">₹<?= $book['price_ebook'] ?? $book['price'] ?></strong><br>
      <a href="book-detail.php?id=<?= $book['book_id'] ?>" class="btn btn-sm btn-dark mt-2">View</a>
    </div>
  </div>
</div>

        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center">No results found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php else: ?>


<section id="recommended-books" class="py-5" style="background-color: #f4f4f4;">
  <div class="container">
    <h2 class="mb-4 text-center" style="color: #6C4E3D;">Recommended Books</h2>
    <div class="row justify-content-center">
      <div class="carousel"
     data-flickity='{"contain": true, "pageDots": false, "groupCells": true, "wrapAround": true }'>
        <?php foreach ($recommended_books as $book): ?>
          <div class="carousel-cell" style="width: 150px; margin-right: 10px;">
            <a href="book-detail.php?id=<?= $book['book_id'] ?>" style="text-decoration:none; color:inherit;">
              <div class="card h-100 shadow-sm">
                <img src="<?= htmlspecialchars($book['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>">
                <div class="card-body text-center p-2">
                  <h6 class="card-title mb-1"><?= htmlspecialchars($book['title']) ?></h6>
                  <small class="text-muted"><?= htmlspecialchars($book['author']) ?></small><br>
                  <?php include 'star-rating.php'; ?>
                  <span style="color:#b12704;">₹<?= $book['price_ebook'] ?? $book['price'] ?></span>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="py-5" style="background-color:#f4f4f4;">
  <div class="container">
    <h2 class="mb-4 text-center" style="color: #6C4E3D;">Fantasy Books</h2>
    <div class="row justify-content-center">
      <div class="carousel"
     data-flickity='{"contain": true, "pageDots": false, "groupCells": true, "wrapAround": true }'>

  <?php foreach ($fantasy_books as $book): ?>
    <div class="carousel-cell" style="width: 150px; margin-right: 10px;">
      <a href="book-detail.php?id=<?= $book['book_id'] ?>" style="text-decoration:none; color:inherit;">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($book['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>" style="height:220px; object-fit:cover;">
          <div class="card-body text-center p-2">
            <h6 class="card-title mb-1"><?= htmlspecialchars($book['title']) ?></h6>
            <small class="text-muted"><?= htmlspecialchars($book['author']) ?></small><br>
            <?php include 'star-rating.php'; ?>
            <span style="color:#b12704;">₹<?= $book['price_ebook'] ?? $book['price'] ?></span>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>

</div>

    </div>
    <div class="text-center mt-3">
  <a href="genres.php?name=Fantasy" class="btn" style="background-color:#6C4E3D; color:#fff;">See More</a>
</div>
  </div>
  
</section>


<section class="py-5" style="background-color:#f4f4f4;">
  <div class="container">
    <h2 class="mb-4 text-center" style="color: #6C4E3D;">Romance Books</h2>
    <div class="row justify-content-center">
      <div class="carousel"
     data-flickity='{"contain": true, "pageDots": false, "groupCells": true, "wrapAround": true }'>

  <?php foreach ($romance_books as $book): ?>
    <div class="carousel-cell" style="width: 150px; margin-right: 10px;">
      <a href="book-detail.php?id=<?= $book['book_id'] ?>" style="text-decoration:none; color:inherit;">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($book['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>" style="height:220px; object-fit:cover;">
          <div class="card-body text-center p-2">
            <h6 class="card-title mb-1"><?= htmlspecialchars($book['title']) ?></h6>
            <small class="text-muted"><?= htmlspecialchars($book['author']) ?></small><br>
            <?php include 'star-rating.php'; ?>
            <span style="color:#b12704;">₹<?= $book['price_ebook'] ?? $book['price'] ?></span>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>

</div>
    </div>
    <div class="text-center mt-3">
  <a href="genres.php?name=Romance" class="btn" style="background-color:#6C4E3D; color:#fff;">See More</a>
</div>
  </div>
</section>
<section class="py-5" style="background-color:#f4f4f4;">
  <div class="container">
    <h2 class="mb-4 text-center" style="color: #6C4E3D;">Classic Literature Books</h2>
    <div class="row justify-content-center">
      <div class="carousel"
     data-flickity='{"contain": true, "pageDots": false, "groupCells": true, "wrapAround": true }'>

  <?php foreach ($classic_books as $book): ?>
    <div class="carousel-cell" style="width: 150px; margin-right: 10px;">
      <a href="book-detail.php?id=<?= $book['book_id'] ?>" style="text-decoration:none; color:inherit;">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($book['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>">
          <div class="card-body text-center p-2">
            <h6 class="card-title mb-1"><?= htmlspecialchars($book['title']) ?></h6>
            <small class="text-muted"><?= htmlspecialchars($book['author']) ?></small><br>
            <?php include 'star-rating.php'; ?>
            <span style="color:#b12704;">₹<?= $book['price_ebook'] ?? $book['price'] ?></span>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>

      </div>
    </div>
    <div class="text-center mt-3">
<a href="genres.php?name=Classic%20Literature" class="btn" style="background-color:#6C4E3D; color:#fff;">See More</a>
</div>
  </div>
</section>
<section class="py-5" style="background-color:#f4f4f4;">
  <div class="container">
    <h2 class="mb-4 text-center" style="color: #6C4E3D;">Children's Books</h2>
    <div class="row justify-content-center">
      <div class="carousel"
        data-flickity='{"contain": true, "pageDots": false, "groupCells": true, "wrapAround": true }'>

        <?php foreach ($children_books as $book): ?>
          <div class="carousel-cell" style="width: 150px; margin-right: 10px;">
            <a href="book-detail.php?id=<?= $book['book_id'] ?>" style="text-decoration:none; color:inherit;">
              <div class="card h-100 shadow-sm">
                <img src="<?= htmlspecialchars($book['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>">
                <div class="card-body text-center p-2">
                  <h6 class="card-title mb-1"><?= htmlspecialchars($book['title']) ?></h6>
                  <small class="text-muted"><?= htmlspecialchars($book['author']) ?></small><br>
                  <?php include 'star-rating.php'; ?>
                  <span style="color:#b12704;">₹<?= $book['price_ebook'] ?? $book['price'] ?></span>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
    <div class="text-center mt-3">
  <a href="genres.php?name=Children" class="btn" style="background-color:#6C4E3D; color:#fff;">See More</a>
</div>

  </div>
</section>
<section class="py-5" style="background-color: #f4f4f4;">
  <div class="container">
    <h2 class="mb-4 text-center" style="color: #6C4E3D;">Browse by Genre</h2>
    <div class="carousel"
         data-flickity='{"contain": true, "pageDots": false, "wrapAround": true }'>
         
      <?php
        $genres = [
          "Science Fiction", "Mystery", "Thriller", "Adventure", "History",
          "Horror", "Biography", "Self Help", "Science", "Philosophy", "Comic"
        ];
        foreach ($genres as $genre):
      ?>
        <div class="carousel-cell text-center d-flex align-items-center justify-content-center"
             style="width: 200px; height: 80px; background-color: #6C4E3D; color: white; border-radius: 10px; margin: 5px;">
          <a href="genres.php?name=<?= urlencode($genre) ?>"
             style="color: white; text-decoration: none; font-weight: bold;">
            <?= htmlspecialchars($genre) ?>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>

</body>
</html>
