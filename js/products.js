// ========================
//      AJAX Fetch Products
// ========================
function loadProducts() {
  console.log("loadProducts called");
  const container = $('#products-container');
  
  if (!container.length) {
    console.error("products-container not found!");
    return;
  }
  
  container.html('<div style="width:100%; text-align:center; padding:50px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading products...</p></div>');

  // Try database first, fallback to static
  console.log("Fetching products from database...");
  $.ajax({
    url: 'get_products.php', // Try database first
    type: 'GET',
    dataType: 'json',
    timeout: 5000,
    success: function(data) {
      console.log("✅ Database AJAX Success - Response:", data);
      
      // Check if data is an array
      if (Array.isArray(data) && data.length > 0) {
        console.log("✅ Found " + data.length + " products from database");
        STORE_ITEMS = data;
        if (typeof renderProducts === 'function') {
          renderProducts();
        }
      } else {
        console.warn("⚠️ Database returned empty, trying static data...");
        loadStaticProducts();
      }
    },
    error: function(xhr, status, error) {
      console.warn("❌ Database failed, trying static data...", error);
      loadStaticProducts();
    }
  });
}

function loadStaticProducts() {
  console.log("Loading static products as fallback...");
  $.ajax({
    url: 'get_products_static.php',
    type: 'GET',
    dataType: 'json',
    timeout: 10000,
    success: function(data) {
      console.log("📦 Static AJAX Success - Response:", data);
      
      // Check if data is an array
      if (Array.isArray(data)) {
        if (data.length > 0) {
          console.log("📦 Found " + data.length + " static products");
          STORE_ITEMS = data;
          if (typeof renderProducts === 'function') {
            renderProducts();
          } else {
            console.error("renderProducts function not found!");
            container.html('<div style="text-align:center; padding:20px; color:red;"><p>Error: renderProducts function not found</p></div>');
          }
        } else {
          // Empty array - no products
          console.warn("Static products array is empty");
          STORE_ITEMS = [];
          container.html('<div style="width:100%; text-align:center; padding:50px; color:#666;"><i class="fas fa-box-open" style="font-size:3rem; color:#ddd; margin-bottom:1rem;"></i><h3>No products available</h3><p>Both database and static data are empty.</p><p><a href="setup_database.php" style="color:#3498db; text-decoration:underline;">Click here to add products</a></p></div>');
        }
      } else if (data && data.error) {
        // Error from server
        console.error("Static server error:", data.error);
        container.html('<div style="width:100%; text-align:center; color:red; padding:20px;"><p><strong>Error:</strong> ' + data.error + '</p><p><a href="debug.php" style="color:blue;">Debug Page</a> | <a href="check_connection.php" style="color:blue;">Check Connection</a></p></div>');
      } else {
        // Unknown format
        console.error("Unexpected static data format:", data);
        STORE_ITEMS = [];
        container.html('<div style="width:100%; text-align:center; padding:20px; color:orange;"><p>Unexpected response format from static data.</p><p>Check console (F12) for details.</p><p><a href="debug.php">Debug Page</a></p></div>');
      }
    },
    error: function(xhr, status, error) {
      console.error("Static AJAX Error:", {
        status: status,
        error: error,
        xhr: xhr,
        responseText: xhr.responseText,
        statusCode: xhr.status
      });
      
      let errorMsg = 'Failed to load products from both database and static sources. ';
      
      if (xhr.status === 0) {
        errorMsg += 'Server is not running. Please start XAMPP Apache.';
      } else if (xhr.status === 404) {
        errorMsg += 'Static products file not found.';
      } else if (xhr.status === 500) {
        errorMsg += 'Server error. Check PHP errors.';
      } else {
        errorMsg += 'Error: ' + error + ' (Status: ' + xhr.status + ')';
      }
      
      container.html('<div style="width:100%; text-align:center; color:red; padding:20px;"><p>' + errorMsg + '</p><p>Response: ' + (xhr.responseText ? xhr.responseText.substring(0, 200) : 'No response') + '</p><p><a href="debug.php" style="color:blue;">Debug Page</a> | <a href="get_products.php" target="_blank">Test Database API</a> | <a href="get_products_static.php" target="_blank">Test Static API</a></p></div>');
    }
  });
}

// ========================
//      Products Renderer
// ========================
function renderProducts() {
  console.log("renderProducts called");
  console.log("STORE_ITEMS:", STORE_ITEMS);
  console.log("STORE_ITEMS length:", STORE_ITEMS ? STORE_ITEMS.length : 0);
  
  const section = $('#products-container');
  const empty = $('#empty-state');
  
  if (!section.length) {
    console.error("products-container element not found!");
    return;
  }
  
  section.empty();

  if (!STORE_ITEMS || STORE_ITEMS.length === 0) {
    console.warn("STORE_ITEMS is empty or undefined");
    if (empty.length) {
      empty.show();
      section.hide();
    }
    return;
  }

  const results = STORE_ITEMS.filter(p => {
    const cat = p.category || p.cat || ''; 
    const name = (p.name || '').toString();
    const desc = (p.description || p.desc || '').toString();
    
    const categoryMatch = selectedCategory === "all" || cat === selectedCategory;
    const searchMatch = name.toLowerCase().includes(searchKey.toLowerCase()) || 
                       desc.toLowerCase().includes(searchKey.toLowerCase());
    
    return categoryMatch && searchMatch;
  });

  console.log("Filtered results:", results.length, "out of", STORE_ITEMS.length);

  if (results.length === 0) {
    if (empty.length) {
      empty.show();
      section.hide();
    }
    return;
  }

  if (empty.length) {
    empty.hide();
  }
  section.show();
  section.css('display', 'block');

  // Clear section before adding
  section.empty();

  $.each(results, function(index, p) {
    const id = p.id;
    const name = p.name || 'Unnamed Product';
    const price = parseFloat(p.price || 0).toFixed(2);
    const img = p.image || p.img || 'assets/placeholder.jpg';
    const cat = p.category || p.cat || 'other';
    const desc = p.description || p.desc || 'No description available';

    const card = `
      <div class="product-card" data-category="${cat}">
        <div class="category-badge">${cat.toUpperCase()}</div>
        <img src="${img}" alt="${name}" class="product-image" loading="lazy" onerror="this.onerror=null; this.src='assets/placeholder.jpg';">
        <div class="product-info">
          <h2 class="product-title">${name}</h2>
          <p class="product-description">${desc}</p>
          <p class="product-price">$${price}</p>
          <button class="add-to-cart" data-id="${id}">
             <i class="fas fa-shopping-cart"></i> ADD
          </button>
        </div>
      </div>
    `;
    section.append(card);
  });
  
  console.log("Products rendered successfully. Count:", results.length);
}

