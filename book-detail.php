<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

// get book ID from URL
$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// fetch the book details
$stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    die("Book not found.");
}

// Handle rating update if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'])) {
    $new_rating = floatval($_POST['rating']);
    $update_stmt = $conn->prepare("UPDATE books SET rating = ? WHERE book_id = ?");
    $update_stmt->bind_param("di", $new_rating, $book_id);
    $update_stmt->execute();
    // Refresh book data
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($book['title']) ?> - BookBazaar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
  <script src="cart.js" defer></script>
  <style>
    .rating-stars {
      color: #ffc107; /* Yellow color for stars */
      font-size: 1.5rem;
    }
    .rating-form {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin-top: 20px;
    }
    .btn-brown {
      background-color: #6C4E3D;
      color: white;
    }
    .form-select:hover {
        background-color: #F0E6D2 !important;
        border-color: #6C4E3D !important;
    }
    .form-select:focus {
        box-shadow: 0 0 0 0.25rem rgba(108, 78, 61, 0.25) !important;
        border-color: #6C4E3D !important;
    }

</style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container py-5">
  <div class="row">
    <div class="col-md-4">
      <img src="<?= htmlspecialchars($book['image_url']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($book['title']) ?>">
    </div>
    <div class="col-md-8">
      <h2 style="color:#6C4E3D;"><?= htmlspecialchars($book['title']) ?></h2>
      <p class="text-muted">by <?= htmlspecialchars($book['author']) ?></p>
      
      <!-- Display Rating -->
      <div class="mb-3">
        <span class="rating-stars">
          <?php
          $full_stars = floor($book['rating']);
          $half_star = ($book['rating'] - $full_stars) >= 0.5 ? 1 : 0;
          $empty_stars = 5 - $full_stars - $half_star;
          
          // Full stars
          for ($i = 0; $i < $full_stars; $i++) {
              echo '<i class="bi bi-star-fill"></i>';
          }
          
          // Half star
          if ($half_star) {
              echo '<i class="bi bi-star-half"></i>';
          }
          
          // Empty stars
          for ($i = 0; $i < $empty_stars; $i++) {
              echo '<i class="bi bi-star"></i>';
          }
          
          // Display rating number
          echo ' <span class="text-muted">(' . number_format($book['rating'], 1) . ')</span>';
          ?>
        </span>
      </div>
      
      <p><?= nl2br(htmlspecialchars($book['description'])) ?></p>

      <form id="addToCartForm">
    <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
    <div class="mb-3">
    <label for="format" class="form-label" style="color: #6C4E3D;">Choose Format:</label>
    <select class="form-select" id="format" name="format" required style="
        background-color: #F8F5F2;
        border: 1px solid #6C4E3D;
        color: #6C4E3D;
        padding: 10px 15px;
        border-radius: 4px;
        outline: none;
    ">
        <option value="ebook" selected>eBook - ₹<?= $book['price_ebook'] ?></option>
        <option value="paperback">Paperback - ₹<?= $book['price_paperback'] ?></option>
        <option value="hardcover">Hardcover - ₹<?= $book['price_hardcover'] ?></option>
    </select>
</div>
    <button type="submit" class="btn" style="background-color: #6C4E3D; color: white;">Add to Cart</button>
</form>
    </div>
  </div>
</div>

<!-- Footer -->
  <?php include 'footer.php'; ?>

<!-- Scripts -->

<script>
document.getElementById("addToCartForm").addEventListener("submit", async function(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  
  try {
    const res = await fetch("add-to-cart.php", {
      method: "POST",
      body: formData
    });

    if (res.ok) {
      // Show success feedback
      const toast = new bootstrap.Toast(document.getElementById('cartToast'));
      toast.show();
      
      // Load the updated cart
      await loadCartModal();
      
      // Optionally show the cart modal automatically
      const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
      cartModal.show();
    } else {
      alert("Failed to add item to cart.");
    }
  } catch (error) {
    console.error("Error:", error);
    alert("Something went wrong adding to cart.");
  }
});


</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
