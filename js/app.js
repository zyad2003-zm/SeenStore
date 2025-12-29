// ========================
//      Init App (jQuery Ready)
// ========================
$(document).ready(function() {
  console.log("=== SeenStore Initialization ===");
  
  // Check if opened from file:// protocol
  checkFileProtocol();
  
  // 1. Show products page immediately (don't wait for anything)
  console.log("Showing products page...");
  $('#products-page').show();
  $('#category-filter').show();
  $('#search-input').show();
  
  // 2. Load products from server (always)
  console.log("Loading products...");
  if (typeof loadProducts === 'function') {
    loadProducts();
  } else {
    console.error("loadProducts function not found!");
    // Try direct AJAX call
    $.ajax({
      url: 'get_products_static.php', // Using static version - no database needed
      type: 'GET',
      dataType: 'json',
      success: function(data) {
        console.log("Direct AJAX - Products fetched:", data);
        if (Array.isArray(data) && data.length > 0) {
          if (typeof window.STORE_ITEMS !== 'undefined') {
            window.STORE_ITEMS = data;
          }
          if (typeof renderProducts === 'function') {
            renderProducts();
          } else {
            console.error("renderProducts function not found!");
          }
        } else {
          console.warn("No products found or empty array");
          $('#products-container').html('<div style="text-align:center; padding:50px;"><p>No products available at the moment.</p></div>');
        }
      },
      error: function(xhr, status, error) {
        console.error("Direct AJAX - Error:", error, xhr);
        $('#products-container').html('<div style="text-align:center; padding:50px; color:red;"><p>Error loading products. Check console for details.</p><p><a href="debug.php">Debug Page</a></p></div>');
      }
    });
  }

  // 3. Check login status
  if (isLoggedIn) {
    console.log("User is logged in as:", currentUser?.name);
  } else {
    console.log("User not logged in");
  }

  // 4. Initialize cart and header
  if (typeof renderCart === 'function') {
    renderCart();
  } else {
    console.warn("renderCart function not found");
  }
  
  if (typeof updateHeader === 'function') {
    updateHeader();
  } else {
    console.warn("updateHeader function not found");
  }
  
  // 5. Initialize events
  if (typeof initEvents === 'function') {
    initEvents();
  } else {
    console.error("initEvents function not found!");
  }
  
  console.log("=== Initialization Complete ===");
});

// ========================
//      Event Listeners (jQuery)
// ========================
function initEvents() {
  console.log("Initializing jQuery events...");

  // Search Input
  $('#search-input').on('input', function() {
    searchKey = $(this).val().toLowerCase();
    if (typeof renderProducts === 'function') renderProducts();
  });

  // Category Buttons
  $('.cat-btn').on('click', function() {
    $('.cat-btn').removeClass('active');
    $(this).addClass('active');
    selectedCategory = $(this).data('category');
    if (typeof renderProducts === 'function') renderProducts();
  });

  // Header Links (Navigation)
  $('.header-link').on('click', function(e) {
    if ($(this).find('.logout-btn').length > 0) return;
    e.preventDefault();
    const page = $(this).data('page');
    
    // Allow navigation to all pages
    if (page && typeof showPage === 'function') {
      showPage(page);
    } else if (page) {
      const pageMap = {
        'products': 'index.html',  // Changed to index.html
        'about': 'about.html',
        'contact': 'contact.html',
        'login': 'login.html'
      };
      if (pageMap[page]) {
        window.location.href = pageMap[page];
      }
    }
  });

  // Cart Button
  $('#cart-btn').on('click', function() {
    if (typeof toggleCart === 'function') toggleCart();
  });

  // Close Sidebar
  $('#close-sidebar').on('click', function() {
    if (typeof toggleCart === 'function') toggleCart();
  });

  // Checkout Button
  $('#checkout-btn').on('click', function() {
    if (typeof openPayment === 'function') openPayment();
  });

  // Close Payment Modal
  $('#close-payment').on('click', function() {
    if (typeof closePayment === 'function') closePayment();
  });

  // Payment Methods Toggle
  $('input[name="payment"]').on('change', function() {
    chosenPayment = $(this).val();
    console.log("💳 Payment method changed to:", chosenPayment);
    if (typeof togglePaymentFields === 'function') togglePaymentFields();
  });

  // Card Number Formatting
  $('#card-number').on('input', function() {
    if (typeof formatCardNumber === 'function') formatCardNumber(this);
  });

  // Payment Form Submit
  $('#payment-form').on('submit', function(e) {
    console.log("📝 Payment form submit event triggered");
    if (typeof submitPayment === 'function') {
      console.log("✅ submitPayment function found, calling it");
      submitPayment(e);
    } else {
      console.log("❌ submitPayment function not found!");
    }
  });
  
  // Also add click event for the button directly
  $(document).on('click', '#payment-form button[type="submit"]', function(e) {
    console.log("🔘 Pay Now button clicked directly");
    e.preventDefault();
    if (typeof submitPayment === 'function') {
      submitPayment(e);
    }
  });
  
  $('#payment-form').on('focusin', function() {
    setTimeout(function() {
      if (typeof togglePaymentFields === 'function') togglePaymentFields();
    }, 100);
  });

  // Add to Cart (Event Delegation)
  $(document).on('click', '.add-to-cart', function() {
    const id = $(this).data('id');
    if (typeof addToCart === 'function') addToCart(id);
  });

  // Cart Quantity Controls (Event Delegation)
  $(document).on('click', '.qty-increase', function() {
    const id = $(this).data('item-id');
    const item = CART.find(i => i.id == id);
    if (item && typeof updateQty === 'function') {
      updateQty(id, item.qty + 1);
    }
  });

  $(document).on('click', '.qty-decrease', function() {
    const id = $(this).data('item-id');
    const item = CART.find(i => i.id == id);
    if (item && typeof updateQty === 'function') {
      updateQty(id, item.qty - 1);
    }
  });

  // Remove Item from Cart (Event Delegation)
  $(document).on('click', '.remove-btn', function() {
    const id = $(this).data('item-id');
    if (id && typeof removeItem === 'function') {
      removeItem(id);
    }
  });

  // Continue Shopping Button
  $('#continue-shopping').on('click', function() {
    $('#success-modal').removeClass('active');
  });

  // Auth Tabs (Login/Register Switch)
  $('.auth-tab-btn').on('click', function(e) {
    e.preventDefault();
    const tab = $(this).data('tab');
    console.log("🔘 Auth tab clicked:", tab);
    if (typeof switchTab === 'function') {
      switchTab(tab);
    } else {
      console.error("❌ switchTab function not found!");
    }
  });

  // Forms
  $('#login-form').on('submit', function(e) {
    if (typeof handleLogin === 'function') handleLogin(e);
  });
  $('#register-form').on('submit', function(e) {
    if (typeof handleRegister === 'function') handleRegister(e);
  });
  $('.contact-form').on('submit', function(e) {
    if (typeof handleContactSubmit === 'function') handleContactSubmit(e);
  });
}

// ========================
//      Page/View Management
// ========================
function showPage(page) {
  console.log("showPage called with:", page);
  
  // Hide all pages first
  $('#products-page, #about-page, #contact-page, #auth-page').hide();
  $('#category-filter').hide();
  $('#search-input').hide();

  currentPage = page;

  $('.header-link').removeClass('active-page');
  $(`.header-link[data-page="${page}"]`).addClass('active-page');

  if (page === "products") {
    console.log("Showing products page");
    $('#products-page').removeClass('hidden').show();
    $('#category-filter').css('display', 'flex');
    $('#search-input').show();
    
    if (typeof STORE_ITEMS !== 'undefined' && STORE_ITEMS.length === 0 && typeof loadProducts === 'function') {
      loadProducts();
    } else if (typeof renderProducts === 'function') {
      renderProducts();
    }

  } else if (page === "about") {
    console.log("Showing about page");
    $('#about-page').removeClass('hidden').show();
  } else if (page === "contact") {
    console.log("Showing contact page");
    $('#contact-page').removeClass('hidden').show();
  } else if (page === "login") {
    console.log("Showing login page");
    $('#auth-page').removeClass('hidden').show();
    if (typeof switchTab === 'function') switchTab('login');
  }
}


// ========================
//      File Protocol Check
// ========================
function checkFileProtocol() {
  if (window.location.protocol === 'file:') {
    // Create error overlay
    const errorOverlay = $(`
      <div id="file-protocol-error" style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        z-index: 99999;
        padding: 50px;
        text-align: center;
        font-family: Arial, sans-serif;
      ">
        <h1 style="color: red; margin-bottom: 20px;">⚠️ File Opening Error!</h1>
        <p style="font-size: 18px; margin: 20px 0;">You are opening the file directly from File System.</p>
        <p style="font-size: 18px; margin: 20px 0;">Please open the website through HTTP Server:</p>
        <p style="font-size: 24px; color: blue; margin: 30px 0;">
          <strong>http://localhost/seenstore/index.html</strong>
        </p>
        <p style="margin: 30px 0;">
          <a href="http://localhost/seenstore/index.html" style="
            padding: 15px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
          ">Open from here</a>
        </p>
        <p style="color: #666;">
          Or open: <a href="http://localhost/seenstore/START_HERE.html">START_HERE.html</a>
        </p>
      </div>
    `);
    
    $('body').append(errorOverlay);
    throw new Error("File opened from file:// - Please use http://localhost/");
  }
}
// ========================
//      Navigation Event Listeners
// ========================
$(document).ready(function() {
  console.log("Navigation event listeners initialized");
  
  // Handle navigation clicks
  $('.header-link[data-page]').click(function(e) {
    e.preventDefault();
    const page = $(this).data('page');
    console.log("Navigation clicked:", page);
    
    // Update URL hash
    window.location.hash = page;
    
    if (page && typeof showPage === 'function') {
      showPage(page);
    }
  });
  
  // Handle direct navigation from URL hash
  function handleHashNavigation() {
    const hash = window.location.hash.substring(1);
    console.log("Hash navigation:", hash);
    if (hash && ['products', 'about', 'contact', 'login'].includes(hash)) {
      showPage(hash);
    } else {
      // Default to products page
      showPage('products');
    }
  }
  
  // Listen for hash changes
  $(window).on('hashchange', handleHashNavigation);
  
  // Handle initial hash on page load
  setTimeout(handleHashNavigation, 100);
});