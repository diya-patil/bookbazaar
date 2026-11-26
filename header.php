<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
?>

<style>
/* Auth Modal Styles */
.bg-brown {
  background-color: #6C4E3D;
}
.btn-brown {
  background-color: #A0522D;
  color: white;
}
.btn-brown:hover {
  background-color: #8B4513;
  color: white;
}
.btn-outline-brown {
  border-color: #A0522D;
  color: #A0522D;
}
.btn-outline-brown:hover {
  background-color: #A0522D;
  color: white;
}
.text-brown {
  color: #A0522D;
}
#authTabs .nav-link {
  background: transparent;
  border: none;
  font-weight: 600;
  opacity: 0.7;
}
#authTabs .nav-link.active {
  opacity: 1;
  border-bottom: 3px solid #D9B08C;
}
.btn-outline-brown.rounded-circle {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
}
.modal { z-index: 1060; }
.modal-backdrop { z-index: 1050; }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="logo.png" alt="BookBazaar Logo" width="40" height="40" class="me-2" />
      <strong>BookBazaar</strong>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 me-3">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="ebooks.php">Browse</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item position-relative">
          <a class="nav-link position-relative" href="#" data-bs-toggle="modal" data-bs-target="#cartModal">
            <i class="bi bi-cart-fill"></i>
          </a>
        </li>
      </ul>
      <div class="d-flex align-items-center">
        <form class="d-flex me-3" method="GET" action="search.php">
          <input id="searchInput" name="search" class="form-control me-2" type="search" placeholder="Search books..." aria-label="Search">
          <button class="btn btn-outline-light" type="submit">
            <i class="bi bi-search"></i>
          </button>
        </form>
        <?php if (isset($_SESSION['user_name'])): ?>
          <span class="text-white me-3">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</span>
          <button id="logoutButton" class="btn btn-outline-light me-2">Logout</button>

        <?php else: ?>
          <button 
            class="btn btn-outline-light me-2" 
            data-bs-toggle="modal" 
            data-bs-target="#authModal" 
            id="authButton"
            aria-haspopup="dialog"
            aria-controls="authModal"
            aria-label="Open login or signup modal">
            <i class="bi bi-person-fill"></i> Login/Signup
          </button>
        <?php endif; ?>
        <button 
          class="btn btn-outline-light" 
          data-bs-toggle="modal" 
          data-bs-target="#enquiryModal"
          aria-haspopup="dialog"
          aria-controls="enquiryModal"
          aria-label="Open enquiry form modal">
          Enquiry
        </button>
      </div>
    </div>
  </div>
</nav>

<!-- Auth Modal -->
<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-brown text-white">
        <ul class="nav nav-tabs w-100 border-0" id="authTabs" role="tablist">
          <li class="nav-item w-50" role="presentation">
            <button class="nav-link active w-100 text-white" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-tab-pane" type="button" role="tab">Login</button>
          </li>
          <li class="nav-item w-50" role="presentation">
            <button class="nav-link w-100 text-white" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup-tab-pane" type="button" role="tab">Sign Up</button>
          </li>
        </ul>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="tab-content" id="authTabsContent">
          <!-- Login -->
          <div class="tab-pane fade show active" id="login-tab-pane" role="tabpanel">
            <form id="loginForm">
              <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" id="loginEmail" required>
              </div>
              <div class="mb-3">
                <label>Password</label>
                <div class="input-group">
                  <input type="password" class="form-control" id="loginPassword" required>
                  <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword">
                    <i class="bi bi-eye-slash"></i>
                  </button>
                </div>
              </div>
              <button type="submit" class="btn btn-brown w-100">Login</button>
            </form>
          </div>
          <!-- Signup -->
          <div class="tab-pane fade" id="signup-tab-pane" role="tabpanel">
            <form id="signupForm">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label>First Name</label>
                  <input type="text" class="form-control" id="firstName" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label>Last Name</label>
                  <input type="text" class="form-control" id="lastName" required>
                </div>
              </div>
              <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" id="signupEmail" required>
              </div>
              <div class="mb-3">
                <label>Password</label>
                <div class="input-group">
                  <input type="password" class="form-control" id="signupPassword" required>
                  <button class="btn btn-outline-secondary" type="button" id="toggleSignupPassword">
                    <i class="bi bi-eye-slash"></i>
                  </button>
                </div>
              </div>
              <div class="mb-3">
                <label>Confirm Password</label>
                <div class="input-group">
                  <input type="password" class="form-control" id="confirmPassword" required>
                  <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                    <i class="bi bi-eye-slash"></i>
                  </button>
                </div>
              </div>
              <button type="submit" class="btn btn-brown w-100">Sign Up</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-white">
        <h5 class="modal-title" id="cartModalLabel" style="color:#6C4E3D;">
          <i class="bi bi-cart-fill me-2"></i> Your Cart
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body bg-white" id="cartModalBody">
        <div class="text-center p-4" style="color:#6C4E3D;">
          <div class="spinner-border text-brown" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2">Loading your cart...</p>
        </div>
      </div>
      <div class="modal-footer bg-white border-top-0 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-brown flex-grow-1 me-2" data-bs-dismiss="modal">
          <i class="bi bi-arrow-left me-2"></i> Continue Shopping
        </button>
        <a href="checkout.php" class="btn btn-brown flex-grow-1 ms-2">
          <i class="bi bi-bag-check me-2"></i> Proceed to Checkout
        </a>
      </div>
    </div>
  </div>
</div>


<!-- Enquiry Modal - Fixed Version -->
<div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-modal="true" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-brown text-white">
        <h5 class="modal-title" id="enquiryModalLabel">Enquiry Form</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="enquiryForm" action="save-enquiry.php" method="post">
        <div class="modal-body">
          <div class="mb-3">
            <label for="enquiryName" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="enquiryName" name="name" required>
          </div>
          <div class="mb-3">
            <label for="enquiryEmail" class="form-label">Email address</label>
            <input type="email" class="form-control" id="enquiryEmail" name="email" required>
          </div>
          <div class="mb-3">
            <label for="enquiryPhone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="enquiryPhone" name="phone">
          </div>
          <div class="mb-3">
            <label for="enquiryMessage" class="form-label">Your Enquiry</label>
            <textarea class="form-control" id="enquiryMessage" name="message" rows="4" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-brown">Submit Enquiry</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Toast for enquiry success -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 2000">
  <div id="enquiryToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="2000" data-bs-autohide="true">
    <div class="d-flex">
      <div class="toast-body">
        Your enquiry has been submitted successfully!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<!-- Cart Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 2000">
  <div id="cartToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #f9f5f0; border-left: 4px solid #6C4E3D !important;">
    <div class="d-flex">
      <div class="toast-body d-flex align-items-center">
        <i class="bi bi-check-circle-fill me-2" style="color:#6C4E3D;"></i>
        <span style="color:#6C4E3D;">Item added to cart successfully!</span>
      </div>
      <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close" style="color:#6C4E3D;"></button>
    </div>
  </div>
</div>

<!-- Remove toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 2000">
  <div id="removeToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #f9f5f0; border-left: 4px solid #dc3545 !important;">
    <div class="d-flex">
      <div class="toast-body d-flex align-items-center">
        <i class="bi bi-check-circle-fill me-2" style="color:#dc3545;"></i>
        <span style="color:#6C4E3D;">Item removed from cart!</span>
      </div>
      <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close" style="color:#6C4E3D;"></button>
    </div>
  </div>
</div>

<!-- Login Success Modal -->
<div class="modal fade" id="loginSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body p-4">
        <h5 class="mb-0" style="color:black;">Login Successful!</h5>
      </div>
    </div>
  </div>
</div>

<!-- Logout Success Modal -->
<div class="modal fade" id="logoutSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body p-4">
        <h5 class="mb-0" style="color:black;">Logged out successfully!</h5>
      </div>
    </div>
  </div>
</div>

<!-- Success Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
  <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        ✅ Account created successfully!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
async function loadCartModal() {
  const modalBody = document.getElementById("cartModalBody");
  if (!modalBody) return;

  modalBody.innerHTML = `<div class="text-center p-4">Loading cart...</div>`;

  try {
    const res = await fetch('get-cart.php?t=' + Date.now());
    const items = await res.json();

    if (!items || !items.length) {
      modalBody.innerHTML = `<div class="text-center p-4">Your cart is empty.</div>`;
      return;
    }

    let html = '<ul class="list-group">';
    let total = 0;
    items.forEach(item => {
      const price = parseFloat(item.price ?? 0);
      const quantity = parseInt(item.quantity ?? 1);
      const subtotal = price * quantity;
      total += subtotal;

      html += `
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <strong>${item.title}</strong><br>
            Format: ${item.format}<br>
            Qty: ${quantity}<br>
            Price: ₹${price}
          </div>
          <div>
            ₹${subtotal}
            <button class="btn btn-sm btn-danger remove-item mt-2" data-id="${item.cart_id}">
              <i class="bi bi-trash"></i> Remove
            </button>
          </div>
        </li>
      `;
    });
    html += `</ul><div class="mt-3 text-end"><strong>Total: ₹${total}</strong></div>`;
    modalBody.innerHTML = html;

    // Add event listeners to all remove buttons
    document.querySelectorAll('.remove-item').forEach(button => {
      button.addEventListener('click', async function() {
        const cartId = this.getAttribute('data-id');
        const res = await fetch(`remove-from-cart.php?id=${cartId}`);
        
        if (res.ok) {
          // Show removal success toast
          const toast = new bootstrap.Toast(document.getElementById('removeToast'));
          toast.show();
          
          // Reload the cart content
          await loadCartModal();
        } else {
          alert("Failed to remove item from cart.");
        }
      });
    });
  } catch (err) {
    modalBody.innerHTML = `<div class="text-danger p-4">Failed to load cart.</div>`;
    console.error("Cart load error:", err);
  }
}
document.addEventListener('DOMContentLoaded', function() {
  // Debugging function
  function checkAuthModal() {
    const button = document.getElementById('authButton');
    const modal = document.getElementById('authModal');
    
    if (!button || !modal) {
      console.error('Auth elements not found');
      return false;
    }
    
    if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
      console.error('Bootstrap JS not loaded');
      return false;
    }
    
    return true;
  }

  // Initialize modals if check passes
  if (checkAuthModal()) {
    const authModal = new bootstrap.Modal('#authModal');

    document.getElementById('authButton').addEventListener('click', function() {
      console.log('Auth button clicked');
    });

    // Signup form
    document.getElementById('signupForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      const submitButton = this.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;
      
      try {
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
        
        const data = {
          fullName: document.getElementById('firstName').value + ' ' + document.getElementById('lastName').value,
          email: document.getElementById('signupEmail').value,
          password: document.getElementById('signupPassword').value
        };
        const confirm = document.getElementById('confirmPassword').value;
        
        if (data.password !== confirm) {
          throw new Error("Passwords do not match.");
        }

        const res = await fetch('register.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify(data)
        });

        if (!res.ok) throw new Error('Network response was not ok');
        
        const result = await res.json();
        
        if (result.success) {
  const toast = new bootstrap.Toast(document.getElementById('successToast'));
  toast.show();
  document.getElementById('login-tab').click();
  this.reset();
} else {
  throw new Error(result.error || "Signup failed");
}

      } catch (error) {
        console.error('Signup error:', error);
        alert(error.message);
      } finally {
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
      }
    });

    // Login form
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      const submitButton = this.querySelector('button[type="submit"]');
      const originalText = submitButton.innerHTML;
      
      try {
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Logging in...';
        
        const data = {
          email: document.getElementById('loginEmail').value,
          password: document.getElementById('loginPassword').value
        };

        const res = await fetch('login.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify(data)
        });

        if (!res.ok) throw new Error('Network response was not ok');
        
        const result = await res.json();
        
        if (result.success) {
          const modal = bootstrap.Modal.getInstance(document.getElementById('authModal'));
          modal.hide();

          const loginSuccessModal = new bootstrap.Modal(document.getElementById('loginSuccessModal'));
          loginSuccessModal.show();

          setTimeout(() => {
            loginSuccessModal.hide();
            location.reload();
          }, 4000);
        } else {
          throw new Error(result.error || "Login failed");
        }
      } catch (error) {
        console.error('Login error:', error);
        alert(error.message);
      } finally {
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
      }
    });

    // Auto-show signup tab if URL hash
    if (window.location.hash === '#signup') {
      const signupTab = new bootstrap.Tab('#signup-tab');
      signupTab.show();
      authModal.show();
    }

    // Toggle password visibility
    function toggleVisibility(buttonId, inputId) {
      const button = document.getElementById(buttonId);
      if (!button) return;

      button.addEventListener('click', function() {
        const input = document.getElementById(inputId);
        if (!input) return;

        const icon = this.querySelector('i');
        if (input.type === 'password') {
          input.type = 'text';
          icon?.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
          input.type = 'password';
          icon?.classList.replace('bi-eye', 'bi-eye-slash');
        }
      });
    }
    toggleVisibility('toggleSignupPassword', 'signupPassword');
    toggleVisibility('toggleLoginPassword', 'loginPassword');
    toggleVisibility('toggleConfirmPassword', 'confirmPassword');
  }

  // Enquiry form submit
  document.getElementById('enquiryForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    try {
      submitButton.disabled = true;
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';
      
      const data = {
        name: document.getElementById('enquiryName').value,
        email: document.getElementById('enquiryEmail').value,
        phone: document.getElementById('enquiryPhone').value,
        message: document.getElementById('enquiryMessage').value
      };
      
      const res = await fetch('save-enquiry.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(data)
      });

      if (!res.ok) throw new Error('Network response was not ok');
      
      const result = await res.json();
      
      if (result.success) {
        const modal = bootstrap.Modal.getInstance(document.getElementById('enquiryModal'));
        modal.hide();

        setTimeout(() => {
          const backdrop = document.querySelector('.modal-backdrop');
          if (backdrop) backdrop.remove();
          document.body.classList.remove('modal-open');
          document.body.style.overflow = '';
          document.body.style.paddingRight = '';
        }, 500);

        document.getElementById('enquiryForm').reset();

        const toast = new bootstrap.Toast(document.getElementById('enquiryToast'));
        toast.show();
      } else {
        throw new Error(result.error || "Failed to submit enquiry");
      }
    } catch (error) {
      console.error('Enquiry error:', error);
      alert(error.message);
    } finally {
      submitButton.disabled = false;
      submitButton.innerHTML = originalText;
    }
  });

  // Logout handler
  document.getElementById('logoutButton')?.addEventListener('click', async function() {
    const button = this;
    const originalText = button.innerHTML;
    
    try {
      button.disabled = true;
      button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Logging out...';
      
      const res = await fetch('logout.php', { method: 'POST' });
      
      if (!res.ok) throw new Error('Network response was not ok');
      
      const result = await res.json();
      
      if (result.success) {
        const logoutSuccessModal = new bootstrap.Modal(document.getElementById('logoutSuccessModal'));
        logoutSuccessModal.show();

        setTimeout(() => {
          logoutSuccessModal.hide();
          location.reload();
        }, 2000);
      } else {
        throw new Error(result.error || "Logout failed");
      }
    } catch (error) {
      console.error('Logout error:', error);
      alert(error.message);
    } finally {
      button.disabled = false;
      button.innerHTML = originalText;
    }
  });

  // Cart modal handling
  const cartModal = document.getElementById('cartModal');
  if (cartModal) {
    const bsCartModal = new bootstrap.Modal(cartModal);
    
    // Load cart when modal is shown
    cartModal.addEventListener('shown.bs.modal', loadCartModal);
    
    // Handle remove item clicks
    // In your cart modal event listener, replace the removal handler with this:
cartModal.addEventListener('click', async function(e) {
  if (e.target.closest('.remove-item')) {
    const button = e.target.closest('.remove-item');
    const cartId = button.getAttribute('data-id');
    button.disabled = true;
    
    try {
      const res = await fetch(`remove-from-cart.php?id=${cartId}`);
      
      if (!res.ok) throw new Error('Network response was not ok');
      
      const result = await res.json(); // Parse JSON response
      
      if (result.success) {
        const toast = new bootstrap.Toast(document.getElementById('removeToast'));
        toast.show();
        await loadCartModal();
      } else {
        throw new Error(result.error || "Failed to remove item");
      }
    } catch (error) {
      console.error('Remove item error:', error);
      alert(error.message);
    } finally {
      button.disabled = false;
    }
  }
});
  }

  // Improved loadCartModal function
  async function loadCartModal() {
    const modalBody = document.getElementById("cartModalBody");
    if (!modalBody) return;

    modalBody.innerHTML = `<div class="text-center p-4">Loading cart...</div>`;

    try {
      const res = await fetch('get-cart.php?t=' + Date.now());
      
      if (!res.ok) throw new Error('Failed to load cart');
      
      const items = await res.json();

      if (!items || !items.length) {
        modalBody.innerHTML = `<div class="text-center p-4">Your cart is empty.</div>`;
        return;
      }

      let html = '<ul class="list-group">';
      let total = 0;
      
      items.forEach(item => {
        const price = parseFloat(item.price ?? 0);
        const quantity = parseInt(item.quantity ?? 1);
        const subtotal = price * quantity;
        total += subtotal;

        html += `
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
              <strong>${item.title}</strong><br>
              Format: ${item.format}<br>
              Qty: ${quantity}<br>
              Price: ₹${price}
            </div>
            <div>
              ₹${subtotal}
              <button class="btn btn-sm btn-danger remove-item mt-2" data-id="${item.cart_id}">
                <i class="bi bi-trash"></i> Remove
              </button>
            </div>
          </li>
        `;
      });
      
      html += `</ul><div class="mt-3 text-end"><strong>Total: ₹${total}</strong></div>`;
      modalBody.innerHTML = html;
      
    } catch (error) {
      console.error('Cart load error:', error);
      modalBody.innerHTML = `<div class="text-danger p-4">Failed to load cart. Please try again.</div>`;
    }
  }
});
</script>
