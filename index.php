<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
$stmt = $conn->prepare("SELECT * FROM books WHERE recommended=1");
$stmt->execute();
$result = $stmt->get_result();
$recommended_books = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>BookBazaar</title>
<!-- 1. Bootstrap CSS (framework first) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- 2. Bootstrap Icons (related to framework) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- 3. Google Fonts (after frameworks) -->
<link href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap" rel="stylesheet">

<!-- 4. Your custom CSS (last to override if needed) -->
<link rel="stylesheet" href="header.css">
<style>
  body {
    font-family: 'Open Sans', sans-serif;
    background-color: #FAF9F6;
    color: #2E4053;
  }


  h5 {
    color: #FAF9F6;
  }

  h1:not(.navbar-brand h1), 
  h2:not(.navbar-brand h2), 
  h3:not(.navbar-brand h3), 
  h4:not(.navbar-brand h4) {
    font-family: 'Lora', serif;
    color: #6C4E3D;
  }
  .btn-primary {
    background-color: #A0522D;
    border: none;
  }

  .btn-primary:hover {
    background-color: #8B4513;
  }

  .btn-outline-dark:hover {
    background-color: #6C4E3D;
    color: white;
  }

  footer {
    color: #FAF9F6;
  }

  footer a:hover {
    text-decoration: underline;
    color: #D9B08C;
  }

  .carousel-caption {
    background-color: rgba(0, 0, 0, 0.5);
    padding: 1rem;
    border-radius: 10px;
  }

  html {
    scroll-behavior: smooth;
  }

  .carousel-item img {
    height: 500px;
    object-fit: cover;
  }

  /* Modal Styling */
  


  /* Tabs styling */
  .nav-tabs .nav-link.active {
    background-color: #A0522D;
    color: #fff !important;
    border: none;
    border-radius: 5px 5px 0 0;
  }

  .nav-tabs .nav-link {
    color: #6C4E3D;
    font-weight: 600;
  }
  .choose-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.choose-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
}

</style>

</head>

<body>
<?php include 'header.php'; ?>

  <!-- Hero Section -->
<section id="home" class="py-5 text-center" style="background-color: #FAF9F6;">
  <div class="container">
    <h1 class="display-4" style="color: #6C4E3D;">Your Digital Bookstore</h1>
    <p class="lead" style="color: #2E4053;">Buy and download Books, PDFs, and Kindle editions instantly at BookBazaar.</p>
    <div class="mt-4">
      <a href="ebooks.php" class="btn btn-lg" style="background-color: #A0522D; color: white;">Browse Books</a>
    </div>
  </div>
</section> 


  <!-- Carousel Section -->
  <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="carousel1.jpg" class="d-block w-100" alt="Categories">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h2 class="text-white">Explore Books by Category</h2>
          <p class="text-light">Fiction, Non-fiction, Classics, Self-help, and more!</p>
        </div>
      </div>

      <div class="carousel-item">
        <img src="carousel2.jpg" class="d-block w-100" alt="Instant Downloads">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h2 class="text-white">Instant PDF & Kindle Downloads</h2>
          <p class="text-light">Access your books anywhere, anytime on any device.</p>
        </div>
      </div>

      <div class="carousel-item">
        <img src="carousel3.jpg" class="d-block w-100" alt="Bestsellers">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h2 class="text-white">Top Trending Bestsellers</h2>
          <p class="text-light">Discover what everyone is reading right now!</p>
        </div>
      </div>

    </div> 

    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div> 

 <!-- About Us Section -->
<section id="about" style="background-color: #FAF9F6; min-height: 50vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4">
        <img src="logo.png" alt="About BookBazaar" class="img-fluid rounded shadow" />
      </div>
      <div class="col-md-6">
        <h2 class="fw-bold" style="color: #6C4E3D;">About BookBazaar</h2>
        <p class="lead" style="color: #2E4053;">
          At <strong>BookBazaar</strong>, we believe that books should be accessible, affordable, and enjoyable for everyone. Whether you're into fiction, non-fiction, academic materials, or the latest bestsellers, our digital bookstore offers something for every reader.
        </p>
        <p style="color: #2E4053;">
          With instant downloads in ePub, PDF, and Kindle formats, we make reading easy and convenient. Explore thousands of books, curated just for you.
        </p>
        <a href="about.php" class="btn btn-sm btn-outline-secondary mt-2">Read More</a>
      </div>
    </div>
  </div>
</section> 

<!-- Browse Through Categories Section -->
<section id="categories" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4" style="color: #6C4E3D;">Browse Through Categories</h2>

    <div id="genreCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

      <!-- First Slide -->
<div class="carousel-item active">
  <div class="d-flex justify-content-center gap-3 flex-wrap">
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Fantasy" class="text-decoration-none text-dark">Fantasy</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Romance" class="text-decoration-none text-dark">Romance</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Science%20Fiction" class="text-decoration-none text-dark">Science Fiction</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Classic%20Literature" class="text-decoration-none text-dark">Classics</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Children" class="text-decoration-none text-dark">Children's Books</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Mystery" class="text-decoration-none text-dark">Mystery</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Thriller" class="text-decoration-none text-dark">Thriller</a>
        </h5>
      </div>
    </div>
  </div>
</div>
        <!-- Second Slide -->
<div class="carousel-item">
  <div class="d-flex justify-content-center gap-3 flex-wrap">
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Adventure" class="text-decoration-none text-dark">Adventure</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Horror" class="text-decoration-none text-dark">Horror</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Biography" class="text-decoration-none text-dark">Biography</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Self%20Help" class="text-decoration-none text-dark">Self Help</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=History" class="text-decoration-none text-dark">History</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Science" class="text-decoration-none text-dark">Science</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Comic" class="text-decoration-none text-dark">Comics</a>
        </h5>
      </div>
    </div>
    <div class="card text-center" style="width: 12rem;">
      <div class="card-body bg-white rounded shadow">
        <h5 class="card-title">
          <a href="genres.php?name=Philosophy" class="text-decoration-none text-dark">Philosophy</a>
        </h5>
      </div>
    </div>
  </div>
</div>

      </div> <!-- carousel-inner -->

      <!-- carousel controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#genreCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#genreCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div> <!-- carousel -->

  </div>
</section>


<!-- Why Choose Us Section -->
<section class="py-5" style="background-color: #FAF9F6;">
  <div class="container">
    <h2 class="text-center mb-5" style="color: #6C4E3D;">Why Choose Us</h2>
    <div class="row text-center g-4">

      <div class="col-md-4">
<div class="p-4 border rounded shadow-sm h-100 bg-white choose-card">
          <img src="https://cdn-icons-png.flaticon.com/512/3652/3652191.png" alt="Wide Selection" width="60" class="mb-3">
          <h5 style="color:black;">Wide Selection of Books</h5>
          <p class="text-muted">Explore thousands of eBooks across every genre and category.</p>
        </div>
      </div>

      <div class="col-md-4">
<div class="p-4 border rounded shadow-sm h-100 bg-white choose-card">
          <img src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png" alt="Instant Download" width="60" class="mb-3">
          <h5 style="color:black;">Instant Download</h5>
          <p class="text-muted">Get immediate access to your books with secure digital downloads.</p>
        </div>
      </div>

      <div class="col-md-4">
<div class="p-4 border rounded shadow-sm h-100 bg-white choose-card">
          <img src="https://cdn-icons-png.flaticon.com/512/891/891419.png" alt="Affordable Pricing" width="60" class="mb-3">
          <h5 style="color:black;">Affordable Pricing</h5>
          <p class="text-muted">Enjoy competitive pricing with great deals and offers on bestsellers.</p>
        </div>
      </div>

      <div class="col-md-4">
<div class="p-4 border rounded shadow-sm h-100 bg-white choose-card">
          <img src="https://cdn-icons-png.flaticon.com/512/1570/1570887.png" alt="Reading Progress" width="60" class="mb-3">
          <h5 style="color:#6C4E3D;">Reading Progress Tracking</h5>
          <p class="text-muted">Sync your reading progress across all devices and pick up where you left off.</p>
        </div>
      </div>

      <div class="col-md-4">
<div class="p-4 border rounded shadow-sm h-100 bg-white choose-card">
          <img src="https://cdn-icons-png.flaticon.com/512/4784/4784336.png" alt="Expert Recommendations" width="60" class="mb-3">
          <h5 style="color:#6C4E3D;">Expert Recommendations</h5>
          <p class="text-muted">Get personalized book suggestions from our literary experts.</p>
        </div>
      </div>

      <div class="col-md-4">
<div class="p-4 border rounded shadow-sm h-100 bg-white choose-card">
          <img src="https://cdn-icons-png.flaticon.com/512/1029/1029135.png" alt="Loyalty Program" width="60" class="mb-3">
          <h5 style="color:#6C4E3D;">Rewarding Loyalty Program</h5>
          <p class="text-muted">Earn points with every purchase and redeem them for exclusive benefits.</p>
        </div>
      </div>
    </div>
  </div>
</section> 

<!-- Testimonials Section -->
<section class="py-5" style="background-color: #FAF9F6;">
  <div class="container">
    <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm"> <!-- White box container -->
      <h2 class="text-center mb-5" style="color: #6C4E3D;">What Our Readers Say</h2>
      
      <div class="position-relative"> <!-- Relative positioning for carousel controls -->
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <!-- Testimonial Item 1 -->
            <div class="carousel-item active">
              <div class="mx-auto" style="max-width: 800px;">
                <blockquote class="blockquote mb-0">
                  <p class="mb-4 fs-5">"BookBazaar has completely changed how I read! The instant downloads are so convenient."</p>
                  <footer class="blockquote-footer mt-3">Ananya Mehta, <cite title="Source Title">Delhi</cite></footer>
                </blockquote>
              </div>
            </div>

            <!-- Testimonial Item 2 -->
            <div class="carousel-item">
              <div class="mx-auto" style="max-width: 800px;">
                <blockquote class="blockquote mb-0">
                  <p class="mb-4 fs-5">"Great collection of genres and very affordable. I love browsing through their recommendations."</p>
                  <footer class="blockquote-footer mt-3">Ravi Deshmukh, <cite title="Source Title">Pune</cite></footer>
                </blockquote>
              </div>
            </div>

            <!-- Testimonial Item 3 -->
            <div class="carousel-item">
              <div class="mx-auto" style="max-width: 800px;">
                <blockquote class="blockquote mb-0">
                  <p class="mb-4 fs-5">"I found books here that I couldn't find anywhere else online. Highly recommend!"</p>
                  <footer class="blockquote-footer mt-3">Sneha Iyer, <cite title="Source Title">Mumbai</cite></footer>
                </blockquote>
              </div>
            </div>
          </div>

          <!-- Custom Carousel Controls -->
          <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
      
      <!-- Read More Button -->
      <div class="text-center mt-5">
        <a href="reviews.php" class="btn btn-outline-dark px-4 py-2">Read More Reviews</a>
      </div>
    </div> <!-- End of white box container -->
  </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>