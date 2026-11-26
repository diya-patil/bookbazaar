<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reader Reviews - BookBazaar</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="header.css" />

  <style>
    body { background-color: #fffaf5; font-family: 'Open Sans', sans-serif; }
    .hero-section {
      background: linear-gradient(rgba(108,78,61,0.85), rgba(108,78,61,0.85)),
                  url('https://images.unsplash.com/photo-1512820790803-83ca734da794?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      color: white;
      padding: 100px 0;
      text-align: center;
    }
    .hero-section h1 { font-family: 'Lora', serif; font-size: 3rem; }
    .review-card {
      border: 1px solid #f3e5dc;
      border-radius: 12px;
      padding: 20px;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      height: 100%;
      transition: transform 0.3s;
    }
    .review-card:hover { transform: translateY(-5px); }
    .stars { color: #FFD700; }
    .reviewer { font-weight: bold; color: #6C4E3D; }
    .reviewer i { margin-right: 6px; }
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<!-- Hero -->
<section class="hero-section">
  <div class="container">
    <h1>What Our Readers Say</h1>
    <p class="lead">Real voices, real stories from around the world.</p>
  </div>
</section>

<div class="container py-5">
  <h2 class="text-center mb-5" style="color: #6C4E3D;">Reader Testimonials</h2>

  <div class="row g-4" id="testimonialBlock">
    <?php
      $testimonials = [
        ["text"=>"BookBazaar completely changed my reading habits. The instant downloads are game-changing!", "name"=>"Emily Carter", "stars"=>5],
        ["text"=>"A vast collection at affordable prices. Love their personalized suggestions.", "name"=>"Liam Johnson", "stars"=>4],
        ["text"=>"I discovered rare books I could not find anywhere else. Highly recommend!", "name"=>"Sneha Iyer", "stars"=>5],
        ["text"=>"As a student, I appreciate the budget-friendly physical books and quick delivery.", "name"=>"Arjun Mehta", "stars"=>4],
        ["text"=>"BookBazaar made me excited about reading again. Their community is amazing.", "name"=>"Noah Wilson", "stars"=>5],
        ["text"=>"Incredible variety, easy checkout, and super helpful support team.", "name"=>"Isabella Davis", "stars"=>5],
      ];
      foreach ($testimonials as $r) {
        echo '
        <div class="col-md-6 col-lg-4">
          <div class="review-card h-100">
            <blockquote>"'.htmlspecialchars($r["text"]).'"</blockquote>
            <div class="stars mb-2">';
              for($i=0;$i<$r["stars"];$i++) echo '<i class="bi bi-star-fill"></i>';
              for($i=$r["stars"];$i<5;$i++) echo '<i class="bi bi-star"></i>';
          echo '</div>
            <cite class="reviewer"><i class="bi bi-person-circle"></i>'.htmlspecialchars($r["name"]).'</cite>
          </div>
        </div>';
      }
    ?>
  </div>

  <!-- more reviews hidden -->
  <div class="collapse mt-4" id="moreReviews">
    <div class="row g-4 mt-4">
      <?php
        $more1 = [
          ["text"=>"Such a wide selection of titles!", "name"=>"Lucas White", "stars"=>5],
          ["text"=>"Their checkout was smooth and secure.", "name"=>"Amelia Scott", "stars"=>4],
          ["text"=>"My bookshelf grows every week thanks to BookBazaar!", "name"=>"Mason King", "stars"=>5],
          ["text"=>"Affordable, trustworthy, and great support.", "name"=>"Priya Banerjee", "stars"=>5],
          ["text"=>"They really care about book lovers.", "name"=>"Benjamin Young", "stars"=>4],
          ["text"=>"I discover hidden gems every time!", "name"=>"Harper Adams", "stars"=>5],
        ];
        foreach ($more1 as $r) {
          echo '
          <div class="col-md-6 col-lg-4">
            <div class="review-card h-100">
              <blockquote>"'.htmlspecialchars($r["text"]).'"</blockquote>
              <div class="stars mb-2">';
              for($i=0;$i<$r["stars"];$i++) echo '<i class="bi bi-star-fill"></i>';
              for($i=$r["stars"];$i<5;$i++) echo '<i class="bi bi-star"></i>';
          echo '</div>
              <cite class="reviewer"><i class="bi bi-person-circle"></i>'.htmlspecialchars($r["name"]).'</cite>
            </div>
          </div>';
        }
      ?>
    </div>
  </div>

  <!-- even more reviews hidden -->
  <div class="collapse mt-4" id="moreReviews2">
    <div class="row g-4 mt-4">
      <?php
        $more2 = [
          ["text"=>"Perfect for getting new releases right away.", "name"=>"William Clark", "stars"=>4],
          ["text"=>"Regional language books available too!", "name"=>"Mia Lewis", "stars"=>5],
          ["text"=>"Secure packaging and fast delivery.", "name"=>"Elijah Walker", "stars"=>4],
          ["text"=>"Feels like a real book club!", "name"=>"Sophia Allen", "stars"=>5],
          ["text"=>"Trustworthy site with helpful staff.", "name"=>"Amit Sharma", "stars"=>5],
          ["text"=>"I read more thanks to BookBazaar.", "name"=>"Ava Wright", "stars"=>5],
        ];
        foreach ($more2 as $r) {
          echo '
          <div class="col-md-6 col-lg-4">
            <div class="review-card h-100">
              <blockquote>"'.htmlspecialchars($r["text"]).'"</blockquote>
              <div class="stars mb-2">';
              for($i=0;$i<$r["stars"];$i++) echo '<i class="bi bi-star-fill"></i>';
              for($i=$r["stars"];$i<5;$i++) echo '<i class="bi bi-star"></i>';
          echo '</div>
              <cite class="reviewer"><i class="bi bi-person-circle"></i>'.htmlspecialchars($r["name"]).'</cite>
            </div>
          </div>';
        }
      ?>
    </div>
  </div>

  <!-- Single More button always at bottom -->
  <div class="text-center mt-4">
    <button class="btn btn-outline-secondary" id="moreBtn">More</button>
  </div>

</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const moreBtn = document.getElementById('moreBtn');
  let clickCount = 0;

  moreBtn.addEventListener('click', () => {
    clickCount++;
    if (clickCount === 1) {
      document.getElementById('moreReviews').classList.add('show');
    } else if (clickCount === 2) {
      document.getElementById('moreReviews2').classList.add('show');
      moreBtn.style.display = "none";  // hide after second click
    }
  });
</script>
</body>
</html>
