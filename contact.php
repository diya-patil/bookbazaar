<?php
$successMsg = "";
$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'db.php';

    // honeypot field
    if (!empty($_POST['website'])) {
        die("Spam detected");
    }

    $name = trim($_POST["name"]);
    $email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
    $message = trim($_POST["message"]);

    if (!$email) {
        $errorMsg = "Invalid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $successMsg = "Thank you! Your message has been sent successfully.";
        } else {
            $errorMsg = "Sorry, there was a problem. Please try again.";
        }
        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact - BookBazaar</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Lora&family=Open+Sans&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="header.css">

  <style>
    body {
      font-family: "Open Sans", sans-serif;
      background-color: #fffaf5;
    }
    h1, h2 {
      font-family: "Lora", serif;
    }
    .hero-section {
      background: linear-gradient(rgba(108,78,61,0.8), rgba(108,78,61,0.8)),
        url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      color: white;
      padding: 100px 0;
      text-align: center;
    }
    footer a:hover {
      text-decoration: underline;
      color: #D9B08C;
    }
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<!-- Hero -->
<section class="hero-section">
  <div class="container">
    <h1>Contact BookBazaar</h1>
    <p class="lead">We'd love to hear from you</p>
  </div>
</section>

<!-- Contact Form & Info Section - Side by Side Layout -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <!-- Contact Form Column (Left) -->
      <div class="col-md-6">
        <div class="bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100">
          <div class="d-flex align-items-center mb-4">
            <div class="p-3 rounded-circle me-3" style="background-color: rgba(108, 78, 61, 0.1);">
              <i class="bi bi-envelope-fill fs-3" style="color:#6C4E3D;"></i>
            </div>
            <h2 class="mb-0" style="color:#6C4E3D;">Send Us a Message</h2>
          </div>
          
          <?php if (!empty($successMsg)) : ?>
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
              <?= htmlspecialchars($successMsg) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <?php if (!empty($errorMsg)) : ?>
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
              <?= htmlspecialchars($errorMsg) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>

          <form method="POST" action="contact.php" class="mt-4">
            <div class="mb-3">
              <label for="name" class="form-label fw-medium">Your Name</label>
              <input type="text" class="form-control border-2 py-2" id="name" name="name" placeholder="Enter your full name" required />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label fw-medium">Email Address</label>
              <input type="email" class="form-control border-2 py-2" id="email" name="email" placeholder="name@example.com" required />
            </div>
            <div class="mb-4">
              <label for="message" class="form-label fw-medium">Your Message</label>
              <textarea class="form-control border-2 py-2" id="message" name="message" rows="5" placeholder="Type your message here..." required></textarea>
            </div>
            <!-- honeypot hidden field -->
            <input type="text" name="website" style="display:none">
            <button type="submit" class="btn w-100 py-2 fw-medium" style="background-color: #6C4E3D; color: white; border: none;">
              <i class="bi bi-send-fill me-2"></i> Send Message
            </button>
          </form>
        </div>
      </div>
      
      <!-- Contact Info & Map Column (Right) -->
      <div class="col-md-6">
        <div class="bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100">
          <div class="d-flex align-items-center mb-4">
            <div class="p-3 rounded-circle me-3" style="background-color: rgba(108, 78, 61, 0.1);">
              <i class="bi bi-shop fs-3" style="color:#6C4E3D;"></i>
            </div>
            <h2 class="mb-0" style="color:#6C4E3D;">Our Store & Contact Info</h2>
          </div>
          
          <div class="row g-3 mb-4">
            <!-- Physical Store -->
            <div class="col-md-6">
              <div class="h-100 p-4 rounded-3" style="background-color: #f9f5f0; border: 1px solid rgba(108, 78, 61, 0.1);">
                <div class="d-flex align-items-center mb-2">
                  <i class="bi bi-shop me-2 fs-4" style="color:#6C4E3D;"></i>
                  <h5 class="mb-0" style="color:#6C4E3D;">Physical Store</h5>
                </div>
                <p class="mb-0">
                  123 Book Street,<br>
                  Literary District<br>
                  Bangalore, Karnataka 560001<br>
                  India
                </p>
              </div>
            </div>
            
            <!-- Opening Hours -->
            <div class="col-md-6">
              <div class="h-100 p-4 rounded-3" style="background-color: #f9f5f0; border: 1px solid rgba(108, 78, 61, 0.1);">
                <div class="d-flex align-items-center mb-2">
                  <i class="bi bi-clock me-2 fs-4" style="color:#6C4E3D;"></i>
                  <h5 class="mb-0" style="color:#6C4E3D;">Opening Hours</h5>
                </div>
                <p class="mb-0">
                  <strong>Mon-Fri:</strong> 10AM - 8PM<br>
                  <strong>Sat-Sun:</strong> 9AM - 9PM
                </p>
              </div>
            </div>
          </div>
          
          <!-- Contact Info -->
          <div class="p-4 rounded-3 mb-4" style="background-color: #f9f5f0; border: 1px solid rgba(108, 78, 61, 0.1);">
            <div class="d-flex align-items-center mb-2">
              <i class="bi bi-telephone me-2 fs-4" style="color:#6C4E3D;"></i>
              <h5 class="mb-0" style="color:#6C4E3D;">Contact</h5>
            </div>
            <p class="mb-0">
              <strong>Phone:</strong> +91 80 1234 5678<br>
              <strong>Email:</strong> info@bookbazaar.com<br>
              <strong>Support:</strong> support@bookbazaar.com
            </p>
          </div>
          
          <!-- Get Directions Button -->
          <div class="text-center">
            <a href="https://maps.google.com/?q=123+Book+Street,Bangalore" 
               target="_blank" 
               class="btn w-100 py-2 fw-medium" 
               style="background-color: #6C4E3D; color: white; border: none;">
              <i class="bi bi-geo-alt-fill me-2"></i> Get Directions
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<hr class="my-3">

<div class="container">
  <h2 class="text-center mb-4" style="color:#6C4E3D;">Frequently Asked Questions</h2>
  <div class="accordion" id="faqAccordion">
    
    <div class="accordion-item">
      <h2 class="accordion-header" id="faqOne">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
          How long does it take to get a reply?
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          We typically respond to messages within 24–48 business hours.
        </div>
      </div>
    </div>
    
    <div class="accordion-item">
      <h2 class="accordion-header" id="faqTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
          Can I cancel or edit my order?
        </button>
      </h2>
      <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          As long as your order has not been shipped, you can contact us to modify or cancel it.
        </div>
      </div>
    </div>
    
    <div class="accordion-item">
      <h2 class="accordion-header" id="faqThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
          Do you ship internationally?
        </button>
      </h2>
      <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes! We deliver physical books worldwide, and eBooks can be downloaded instantly from anywhere.
        </div>
      </div>
    </div>
    
    <div class="accordion-item">
      <h2 class="accordion-header" id="faqFour">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
          What payment methods do you accept?
        </button>
      </h2>
      <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          We accept Visa, Mastercard, PayPal, UPI, and other popular global payment methods.
        </div>
      </div>
    </div>
    
    <div class="accordion-item">
      <h2 class="accordion-header" id="faqFive">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
          How can I track my order?
        </button>
      </h2>
      <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Once shipped, you will receive an email with tracking details. You can also track your order under your account.
        </div>
      </div>
    </div>
    
    <div class="accordion-item">
      <h2 class="accordion-header" id="faqSix">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix">
          Is my data safe with BookBazaar?
        </button>
      </h2>
      <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Absolutely. We use secure encryption to protect your personal and payment information at every step.
        </div>
      </div>
    </div>
    
  </div>
</div>


<?php include 'footer.php'; ?>

<!-- Auto dismiss success message -->
<script>
  setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) alert.remove();
  }, 5000);
</script>

</body>
</html>
