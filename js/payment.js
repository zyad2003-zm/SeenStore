// ========================
//      Checkout Logic
// ========================
function openPayment() {
  console.log("🛒 Opening payment modal...");
  console.log("Cart items:", CART.length);
  console.log("Is logged in:", isLoggedIn);
  
  if (CART.length === 0) {
    notify("Cart is empty", "error");
    return;
  }
  if (!isLoggedIn) {
    notify("Login required", "error");
    toggleCart();
    if (typeof showPage === 'function') showPage("login");
    return;
  }
  
  $('#payment-modal').addClass('active');
  console.log("✅ Payment modal opened");
  
  fillOrderSummary();
  setTimeout(function() {
    togglePaymentFields();
    console.log("✅ Payment fields toggled");
  }, 100);
}

function closePayment() {
  $('#payment-modal').removeClass('active');
}

function fillOrderSummary() {
  const box = $('#order-items');
  const total = $('#order-total');
  box.empty();

  let t = 0;
  $.each(CART, function(i, item) {
    const sum = item.price * item.qty;
    t += sum;
    box.append(`<div class="order-item"><span>${item.name} x${item.qty}</span><span>$${sum.toFixed(2)}</span></div>`);
  });

  total.text(`$${t.toFixed(2)}`);
}

function togglePaymentFields() {
  console.log("🔄 Toggling payment fields for:", chosenPayment);
  
  // Hide all fields first
  $('#credit-card-fields, #paypal-fields').hide().removeClass('hidden');
  $('#credit-card-fields input, #paypal-fields input').prop('required', false);

  if (chosenPayment === "credit-card") {
    console.log("💳 Showing credit card fields");
    $('#credit-card-fields').show();
    $('#credit-card-fields input').prop('required', true);
  } else if (chosenPayment === "paypal") {
    console.log("💰 Showing PayPal fields");
    $('#paypal-fields').show();
    $('#paypal-email').prop('required', true);
  }
}

function formatCardNumber(input) {
  let value = $(input).val().replace(/\D/g, '');
  value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
  if (value.length > 19) value = value.substring(0, 19);
  $(input).val(value);
}

function submitPayment(e) {
  e.preventDefault();
  
  console.log("🔥 Pay Now clicked!");
  console.log("Cart:", CART);
  console.log("Logged in:", isLoggedIn);
  console.log("Current user:", currentUser);
  console.log("Chosen payment:", chosenPayment);
  
  // Basic validation
  if (CART.length === 0) {
    notify("Cart is empty", "error");
    return;
  }
  
  if (!isLoggedIn) {
    notify("Please login first", "error");
    return;
  }
  
  // Simple payment method validation
  if (chosenPayment === "credit-card") {
    const cardNumber = $('#card-number').val().replace(/\s/g, '');
    const cvv = $('#cvv').val();
    const cardName = $('#card-name').val();
    const expiryDate = $('#expiry-date').val();
    
    if (!cardNumber || cardNumber.length < 13) {
      notify("Please enter a valid card number", "error");
      return;
    }
    
    if (!cvv || cvv.length < 3) {
      notify("Please enter a valid CVV", "error");
      return;
    }
    
    if (!cardName.trim()) {
      notify("Please enter cardholder name", "error");
      return;
    }
    
    if (!expiryDate) {
      notify("Please select expiry date", "error");
      return;
    }
    
    console.log("✅ Credit card validation passed");
    
  } else if (chosenPayment === "paypal") {
    const paypalEmail = $('#paypal-email').val();
    
    if (!paypalEmail || !paypalEmail.includes('@')) {
      notify("Please enter a valid PayPal email", "error");
      return;
    }
    
    console.log("✅ PayPal validation passed");
  }

  console.log("✅ All validation passed, processing payment...");

  $('#loading-overlay').addClass('active');

  // Calculate total
  const totalAmount = CART.reduce((sum, item) => sum + (item.price * item.qty), 0);
  
  // Prepare order data
  const orderData = {
    user_id: currentUser ? currentUser.id : null,
    customer_email: currentUser ? currentUser.email : 'guest@seenstore.com',
    total_amount: totalAmount,
    payment_method: chosenPayment,
    cart_items: CART
  };
  
  console.log("📦 Order data:", orderData);
  
  // Save order to database
  $.ajax({
    url: 'save_order_db.php',
    type: 'POST',
    contentType: 'application/json',
    data: JSON.stringify(orderData),
    dataType: 'json',
    success: function(response) {
      console.log("📥 Database response:", response);
      $('#loading-overlay').removeClass('active');
      $('#payment-modal').removeClass('active');
      
      if (response && response.success) {
        // Use order ID from database
        $('#order-id').text(response.order_id);
        notify("Order saved to database successfully! 🎉", "success");
        console.log("✅ DATABASE: Order saved with ID:", response.order_id);
      } else {
        // Fallback to random ID
        const orderId = '#SEEN-' + Math.floor(Math.random() * 1000000);
        $('#order-id').text(orderId);
        notify("Payment processed (database error: " + (response ? response.error : "Unknown") + ")", "warning");
        console.log("⚠️ DATABASE: Order not saved -", response ? response.error : "Unknown error");
      }
      
      $('#success-modal').addClass('active');

      // Clear cart
      CART = [];
      saveCart();
      renderCart();
      $('#payment-form')[0].reset();
      
      // Auto-close success modal after 5 seconds
      setTimeout(() => {
         $('#success-modal').removeClass('active');
      }, 5000);
    },
    error: function(xhr, status, error) {
      console.log("❌ AJAX Error:", xhr.responseText);
      $('#loading-overlay').removeClass('active');
      $('#payment-modal').removeClass('active');
      
      // Fallback - still process payment but show warning
      const orderId = '#SEEN-' + Math.floor(Math.random() * 1000000);
      $('#order-id').text(orderId);
      
      notify("Payment processed (database connection failed)", "warning");
      console.log("❌ DATABASE: Failed to save order -", error);
      
      $('#success-modal').addClass('active');

      // Clear cart
      CART = [];
      saveCart();
      renderCart();
      $('#payment-form')[0].reset();
      
      setTimeout(() => {
         $('#success-modal').removeClass('active');
      }, 5000);
    }
  });
}

