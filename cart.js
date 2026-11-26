// Store the cart modal instance globally
let cartModalInstance = null;

async function loadCartModal(showAfterLoad = false) {
  const modalBody = document.getElementById("cartModalBody");
  if (!modalBody) return;

  modalBody.innerHTML = `<div class="text-center p-4">Loading cart...</div>`;

  try {
    const res = await fetch('get-cart.php?t=' + Date.now());
    
    if (!res.ok) {
      throw new Error(`HTTP error! status: ${res.status}`);
    }
    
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
            <button class="btn btn-sm btn-danger remove-item mt-2" 
                    data-cart-id="${item.cart_id}">
              Remove
            </button>
          </div>
        </li>
      `;
    });
    html += `</ul><div class="mt-3 text-end"><strong>Total: ₹${total}</strong></div>`;
    modalBody.innerHTML = html;

    if (showAfterLoad && cartModalInstance) {
      cartModalInstance.show();
    }

  } catch (err) {
    console.error("Cart load error:", err);
    modalBody.innerHTML = `
      <div class="alert alert-danger">
        Failed to load cart: ${err.message}
        <button onclick="loadCartModal()" class="btn btn-sm btn-warning mt-2">Retry</button>
      </div>
    `;
  }
}

// Initialize cart modal when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  const cartModalElement = document.getElementById('cartModal');
  if (cartModalElement) {
    // Initialize modal instance once
    cartModalInstance = new bootstrap.Modal(cartModalElement);
    
    // Load cart when modal is shown
    cartModalElement.addEventListener('shown.bs.modal', function() {
      loadCartModal();
    });
  }
});

// Event delegation for remove buttons
document.addEventListener('click', async function(e) {
  const removeBtn = e.target.closest('.remove-item');
  if (removeBtn) {
    const cartId = removeBtn.dataset.cartId;
    
    // Show loading state
    const originalText = removeBtn.innerHTML;
    removeBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    removeBtn.disabled = true;
    
    try {
      const res = await fetch(`remove-from-cart.php?id=${cartId}`);
      
      if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
      }
      
      const result = await res.json();
      
      if (result.success) {
        if (document.getElementById('removeToast')) {
          const toast = new bootstrap.Toast(document.getElementById('removeToast'));
          toast.show();
        }
        await loadCartModal();
      } else {
        throw new Error(result.error || "Failed to remove item");
      }
    } catch (err) {
      console.error("Remove item error:", err);
      alert(err.message || "Failed to remove item from cart.");
    } finally {
      removeBtn.innerHTML = originalText;
      removeBtn.disabled = false;
    }
  }
});

// For adding items to cart (call this after successful add)
async function showCartAfterAdd() {
  await loadCartModal(true);
}