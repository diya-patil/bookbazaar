<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - BookBazaar</title>
  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- Bootstrap Icons -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
  />
  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap"
    rel="stylesheet"
  />
  <!-- Custom Header CSS -->
  <link rel="stylesheet" href="header.css" />

  <style>
    body {
      font-family: "Open Sans", sans-serif;
      color: #333;
    }
    h1, h2, h3, h4 {
      font-family: "Lora", serif;
      color: #3a2c21;
    }
    .hero-section {
      background: linear-gradient(rgba(58, 44, 33, 0.8), rgba(58, 44, 33, 0.8)), url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      color: white;
      padding: 120px 0;
      text-align: center;
    }
    .hero-section h1 {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }
    .about-icon {
      font-size: 2.5rem;
      color: #6C4E3D;
      margin-bottom: 1rem;
    }
    .section {
      padding: 80px 0;
    }
    .section-alt {
      background-color: #f9f5f0;
    }
    .timeline {
      position: relative;
      max-width: 1200px;
      margin: 0 auto;
    }
    .timeline::after {
      content: '';
      position: absolute;
      width: 6px;
      background-color: #6C4E3D;
      top: 0;
      bottom: 0;
      left: 50%;
      margin-left: -3px;
    }
    .timeline-item {
      padding: 10px 40px;
      position: relative;
      width: 50%;
      box-sizing: border-box;
    }
    .timeline-item::after {
      content: '';
      position: absolute;
      width: 25px;
      height: 25px;
      right: -12px;
      background-color: white;
      border: 4px solid #6C4E3D;
      top: 15px;
      border-radius: 50%;
      z-index: 1;
    }
    .left {
      left: 0;
    }
    .right {
      left: 50%;
    }
    .left::before {
      content: " ";
      height: 0;
      position: absolute;
      top: 22px;
      width: 0;
      z-index: 1;
      right: 30px;
      border: medium solid #6C4E3D;
      border-width: 10px 0 10px 10px;
      border-color: transparent transparent transparent #f9f5f0;
    }
    .right::before {
      content: " ";
      height: 0;
      position: absolute;
      top: 22px;
      width: 0;
      z-index: 1;
      left: 30px;
      border: medium solid #6C4E3D;
      border-width: 10px 10px 10px 0;
      border-color: transparent #f9f5f0 transparent transparent;
    }
    .right::after {
      left: -12px;
    }
    .timeline-content {
      padding: 20px 30px;
      background-color: #f9f5f0;
      position: relative;
      border-radius: 6px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .stats-item {
      text-align: center;
      padding: 30px 20px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: transform 0.3s;
    }
    .stats-item:hover {
      transform: translateY(-5px);
    }
    .stats-number {
      font-size: 2.5rem;
      font-weight: bold;
      color: #6C4E3D;
      margin-bottom: 10px;
    }
    .stats-label {
      font-size: 1.1rem;
      color: #666;
    }
    .vision-box {
      background: linear-gradient(135deg, #6C4E3D 0%, #8a6d5b 100%);
      color: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(108, 78, 61, 0.2);
    }
    .text-beige {
      color: #f8f1e5;
    }
    .text-brown {
      color: #6C4E3D;
    }
    .timeline-content i {
      min-width: 24px;
    }
    /* Mission & Vision Styling */
.mission-vision-box {
  background-color: #fff;
  border: 1px solid rgba(108, 78, 61, 0.2);
  border-radius: 12px;
  background-image: 
    linear-gradient(to bottom, rgba(255,255,255,0.9), rgba(255,255,255,0.9)),
    url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path fill="%236C4E3D" fill-opacity="0.03" d="M30,50 Q50,30 70,50 T90,50 T70,70 T50,90 T30,70 T10,50 T30,30 Z"/></svg>');
  background-size: 120px;
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
}

.mission-vision-box:hover {
  box-shadow: 0 10px 30px rgba(108, 78, 61, 0.15);
  transform: translateY(-5px);
}

.mission-vision-box::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, #6C4E3D, #8a6d5b, #6C4E3D);
}

.border-brown {
  border-color: rgba(108, 78, 61, 0.3) !important;
}

.text-darkbrown {
  color: #3a2c21;
}

.mission-list li {
  padding-left: 2rem;
  transition: all 0.2s ease;
}

.mission-list li:hover {
  transform: translateX(5px);
}

.mission-list li i {
  top: 0.25rem;
  left: 0;
}

@media (max-width: 767.98px) {
  .mission-vision-box {
    padding: 2rem !important;
  }
  .border-end {
    border-right: none !important;
    border-bottom: 2px solid rgba(108, 78, 61, 0.3) !important;
    padding-bottom: 2rem;
    margin-bottom: 2rem;
  }
}
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <h1 style="color:white;">About Us</h1>
    <p class="lead fs-4">Discover the journey of BookBazaar and our passion for connecting readers with great books</p>
  </div>
</section>

<style>
/* About Section Boxes Styling */
.about-icon {
  font-size: 2.5rem;
  color: #6C4E3D;
  margin-bottom: 1rem;
}

/* Change from bg-white to light beige background */
.about-feature-box {
  background-color: #f9f5f0 !important; /* Light beige color */
  padding: 1.5rem;
  border-radius: 0.5rem;
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
  height: 100%;
  transition: all 0.3s ease;
}

.about-feature-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
}

.h-100 {
  height: 100%;
}
</style>

<!-- Updated About Section in White Boxes -->
<section class="section">
  <div class="container">
    <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm mb-5">
      <div class="row justify-content-center">
        <div class="col-lg-10 text-center mb-4">
          <p class="lead">We're your complete book destination - offering both physical books you can hold and eBooks you can carry anywhere, all in one place.</p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-3">
          <div class="text-center p-4 about-feature-box h-100">
            <i class="bi bi-book about-icon"></i>
            <h4 class="mb-3">Physical Books</h4>
            <p>Browse our vast collection of hardcovers and paperbacks, carefully packaged and shipped worldwide with love for book collectors.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="text-center p-4 about-feature-box h-100">
            <i class="bi bi-tablet about-icon"></i>
            <h4 class="mb-3">eBooks</h4>
            <p>Instant access to thousands of digital titles readable on any device - perfect for readers on the go.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="text-center p-4 about-feature-box h-100">
            <i class="bi bi-globe about-icon"></i>
            <h4 class="mb-3">Global Reach</h4>
            <p>Fast delivery for physical books to 45+ countries and instant eBook downloads worldwide - we've got you covered.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="text-center p-4 about-feature-box h-100">
            <i class="bi bi-people about-icon"></i>
            <h4 class="mb-3">Our Community</h4>
            <p>Join 2.5 million readers in book clubs, author meetups, and forums discussing both print and digital reads.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision Section -->
<section class="section position-relative" style="background-color: #f9f5f0; padding: 4rem 0;">
  <!-- Decorative elements -->
  <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="z-index: 0;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at 20% 50%, rgba(108, 78, 61, 0.05) 0%, transparent 30%);"></div>
    <div class="position-absolute bottom-0 end-0 w-100 h-100" style="background: radial-gradient(circle at 80% 70%, rgba(108, 78, 61, 0.05) 0%, transparent 30%);"></div>
  </div>

  <div class="container position-relative" style="z-index: 1;">
    <div class="mission-vision-box bg-white p-4 p-md-5 shadow-lg rounded-3">
      <div class="row g-4">
        <!-- Mission Column -->
        <div class="col-md-6 pe-md-4 border-end border-2 border-brown position-relative">
          
          <h2 class="mb-4 text-darkbrown position-relative">
            <span class="d-inline-block position-relative">
              Our Mission
              <span class="position-absolute bottom-0 start-0 w-100 border-bottom border-3 border-brown" style="opacity: 0.3;"></span>
            </span>
          </h2>
          
          <p class="lead text-black fw-medium mb-4">
            To bridge the physical and digital reading worlds, delivering stories in every format.
          </p>
          
          <p class="text-black mb-4">
            At BookBazaar, we celebrate the tactile joy of physical books and the convenience of eBooks. Whether you prefer turning paper pages or swiping screens, we provide exceptional access to both, ensuring every reader finds their perfect format.
          </p>
          
          <ul class="list-unstyled mission-list">
            <li class="mb-3 ps-3 position-relative">
              <i class="bi bi-check-circle-fill text-success position-absolute start-0"></i>
              <strong class="text-darkbrown d-block mb-1">Physical & Digital</strong>
              <span class="text-black">Curating the best selection of both formats</span>
            </li>
            <li class="mb-3 ps-3 position-relative">
              <i class="bi bi-check-circle-fill text-success position-absolute start-0"></i>
              <strong class="text-darkbrown d-block mb-1">Global Reach</strong>
              <span class="text-black">Shipping physical books worldwide + instant eBook access</span>
            </li>
            <li class="mb-3 ps-3 position-relative">
              <i class="bi bi-check-circle-fill text-success position-absolute start-0"></i>
              <strong class="text-darkbrown d-block mb-1">Format Freedom</strong>
              <span class="text-black">Many titles available in both paperback and digital</span>
            </li>
            <li class="mb-3 ps-3 position-relative">
              <i class="bi bi-check-circle-fill text-success position-absolute start-0"></i>
              <strong class="text-darkbrown d-block mb-1">Sustainable Choices</strong>
              <span class="text-black">Eco-friendly packaging for physical books</span>
            </li>
          </ul>
        </div>
        
        <!-- Vision Column -->
        <div class="col-md-6 ps-md-4 position-relative">
          
          <h2 class="mb-4 text-darkbrown position-relative">
            <span class="d-inline-block position-relative">
              Our Vision
              <span class="position-absolute bottom-0 start-0 w-100 border-bottom border-3 border-brown" style="opacity: 0.3;"></span>
            </span>
          </h2>
          
          <p class="lead text-black fw-medium mb-4">
            To be the bridge between the timeless tradition of physical books and the digital future of reading.
          </p>
          
          <p class="text-black mb-4">
            We see a world where book lovers aren't limited by format. Where you can start reading an eBook during your commute and continue with the physical copy at home. Where beautifully printed books sit alongside their digital counterparts, each serving different needs while telling the same wonderful stories.
          </p>
          
          <div class="mt-5 pt-3 text-center">
            <div class="d-inline-flex align-items-center px-4 py-3 rounded-pill" style="background-color: rgba(108, 78, 61, 0.1);">
              <i class="bi bi-book text-darkbrown fs-3 me-3"></i>
              <i class="bi bi-plus-lg text-darkbrown fs-5 me-3"></i>
              <i class="bi bi-tablet text-darkbrown fs-3 me-3"></i>
              <span class="text-darkbrown fw-medium">Equal love for all book formats</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Journey Timeline in White Box -->
<section class="section">
  <div class="container">
    <div class="bg-white p-4 p-md-5 rounded-3 shadow-sm">
      <div class="text-center mb-5">
        <h2 class="fw-bold text-darkbrown mb-3">Our Journey</h2>
        <p class="text-muted">Key milestones in our story</p>
      </div>
      
      <div class="timeline">
        <!-- Timeline Item 1 -->
        <div class="timeline-item left">
          <div class="timeline-content">
            <h4 class="journey-year">2015</h4>
            <p><i class="bi bi-book text-brown me-2"></i>BookBazaar founded as a physical bookstore in Bangalore with 500 hand-picked titles in our initial collection.</p>
          </div>
        </div> 
        
        <!-- Timeline Item 2 -->
        <div class="timeline-item right">
          <div class="timeline-content">
            <h4 class="journey-year">2017</h4>
            <p>
              <i class="bi bi-tablet text-brown me-2"></i>Launched eBook platform<br>
              <i class="bi bi-truck text-brown me-2"></i>Expanded physical book delivery nationwide<br>
              <i class="bi bi-people text-brown me-2"></i>10,000 registered users
            </p>
          </div>
        </div>
        
        <!-- Timeline Item 3 -->
        <div class="timeline-item left">
          <div class="timeline-content">
            <h4 class="journey-year">2019</h4>
            <p>
              <i class="bi bi-globe text-brown me-2"></i>Began international shipping for physical books<br>
              <i class="bi bi-collection text-brown me-2"></i>100,000+ titles in inventory<br>
              <i class="bi bi-award text-brown me-2"></i>Won "Best Online Bookstore" award
            </p>
          </div>
        </div>
        
        <!-- Timeline Item 4 -->
        <div class="timeline-item right">
          <div class="timeline-content">
            <h4 class="journey-year">2021</h4>
            <p>
              <i class="bi bi-phone text-brown me-2"></i>Mobile app launched<br>
              <i class="bi bi-house-door text-brown me-2"></i>Opened 3 physical fulfillment centers<br>
              <i class="bi bi-person-check text-brown me-2"></i>1 million active users
            </p>
          </div>
        </div>
        
        <!-- Timeline Item 5 -->
        <div class="timeline-item left">
          <div class="timeline-content">
            <h4 class="journey-year">2023</h4>
            <p>
              <i class="bi bi-geo-alt text-brown me-2"></i>Expanded to 5 new countries<br>
              <i class="bi bi-box-seam text-brown me-2"></i>2.5 million books shipped annually<br>
              <i class="bi bi-building text-brown me-2"></i>Flagship physical store opened in Delhi
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* Timeline Styling */
.timeline {
  position: relative;
  max-width: 1200px;
  margin: 0 auto;
}

.timeline::after {
  content: '';
  position: absolute;
  width: 4px;
  background: linear-gradient(to bottom, #6C4E3D, #8a6d5b);
  top: 0;
  bottom: 0;
  left: 50%;
  margin-left: -2px;
  border-radius: 3px;
}

.timeline-item {
  padding: 10px 40px;
  position: relative;
  width: 50%;
  box-sizing: border-box;
}

.timeline-item::after {
  content: '';
  position: absolute;
  width: 20px;
  height: 20px;
  background-color: white;
  border: 3px solid #6C4E3D;
  top: 15px;
  border-radius: 50%;
  z-index: 1;
}

.left {
  left: 0;
}

.right {
  left: 50%;
}

.timeline-content {
  padding: 20px;
  background-color: #f9f5f0; /* Changed to light beige */
  position: relative;
  border-radius: 8px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
  border: 1px solid rgba(108, 78, 61, 0.1);
}

.timeline-content:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(108, 78, 61, 0.1);
}

.journey-year {
  font-family: "Lora", serif;
  color: #6C4E3D;
  margin-bottom: 10px;
  font-size: 1.1rem;
  font-weight: 600;
}

.timeline-content p {
  color: #555;
  font-size: 0.95rem;
  line-height: 1.6;
  margin-bottom: 0;
}

.timeline-content i {
  min-width: 24px;
}

.left::before {
  content: " ";
  height: 0;
  position: absolute;
  top: 22px;
  width: 0;
  z-index: 1;
  right: 30px;
  border: medium solid #f9f5f0; /* Changed to match light beige background */
  border-width: 10px 0 10px 10px;
  border-color: transparent transparent transparent #f9f5f0;
}

.right::before {
  content: " ";
  height: 0;
  position: absolute;
  top: 22px;
  width: 0;
  z-index: 1;
  left: 30px;
  border: medium solid #f9f5f0; /* Changed to match light beige background */
  border-width: 10px 10px 10px 0;
  border-color: transparent #f9f5f0 transparent transparent;
}

.right::after {
  left: -10px;
}

@media (max-width: 767.98px) {
  .timeline::after {
    left: 31px;
  }
  
  .timeline-item {
    width: 100%;
    padding-left: 70px;
    padding-right: 25px;
  }
  
  .timeline-item::after {
    left: 20px;
  }
  
  .left, .right {
    left: 0;
  }
  
  .left::before, .right::before {
    right: auto;
    left: 60px;
    border: medium solid #f9f5f0; /* Changed to match light beige background */
    border-width: 10px 10px 10px 0;
    border-color: transparent #f9f5f0 transparent transparent;
  }
}
</style>
<!-- Reader Statistics -->
<section class="section section-alt">
  <div class="container">
    <h2 class="text-center mb-5">Our Readers</h2>
    <p class="lead text-center mb-5">BookBazaar serves a global community of readers who enjoy both physical books and eBooks.</p>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="stats-item">
          <div class="stats-number">2.5M+</div>
          <div class="stats-label">Active Readers</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-item">
          <div class="stats-number">100K+</div>
          <div class="stats-label">Book Titles</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-item">
          <div class="stats-number">45+</div>
          <div class="stats-label">Countries Served</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-item">
          <div class="stats-number">15M+</div>
          <div class="stats-label">Books Delivered</div>
        </div>
      </div>
    </div>
    <div class="row mt-5">
      <div class="col-md-6">
        <div class="stats-item h-100">
          <h4 class="mb-4">Reader Demographics</h4>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="bi bi-person-fill me-2"></i> 65% Female, 35% Male readers</li>
            <li class="mb-2"><i class="bi bi-bookmark-star-fill me-2"></i> 40% aged 18-34, 30% aged 35-54</li>
            <li class="mb-2"><i class="bi bi-globe2 me-2"></i> Top countries: India, USA, UK, Canada, Australia</li>
            <li class="mb-2"><i class="bi bi-collection me-2"></i> 60% purchase both physical and digital books</li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="stats-item h-100">
          <h4 class="mb-4">Reading Habits</h4>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="bi bi-clock-fill me-2"></i> Average reader spends 5.2 hours/week on our platform</li>
            <li class="mb-2"><i class="bi bi-book-half me-2"></i> 3.2 books purchased per reader annually</li>
            <li class="mb-2"><i class="bi bi-chat-square-text-fill me-2"></i> 500,000+ book reviews submitted</li>
            <li class="mb-2"><i class="bi bi-truck me-2"></i> 1.2M+ physical books shipped last year</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- CTA Box -->
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="p-4 text-center rounded" style="background-color: #ffffff; border: 1px solid #e0d6cc;">
            <h4 class="mb-3">Find Your Next Favorite Book</h4>
            <p class="mb-4">Browse our collection of eBooks and start reading instantly</p>
            <a href="ebooks.php" class="btn px-4 py-2" style="background-color: #6C4E3D; color: #f8f1e5; border: none;">
              <i class="bi bi-book me-2"></i> Explore Books
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>