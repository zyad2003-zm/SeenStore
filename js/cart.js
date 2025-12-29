// ========================
//      Cart Logic
// ========================
function addToCart(id) {
  if (!isLoggedIn) {
    notify("Please login first to add items to cart", "warning");
    // Redirect to login page if not on login page
    if (window.location.pathname.indexOf('login.html') === -1) {
      window.location.href = 'login.html';
    }
    return;
  }

  const item = STORE_ITEMS.find(p => p.id == id);
  
  if (!item) {
      console.error("Item not found:", id);
      return;
  }

  const exists = CART.find(c => c.id == id);

  if (exists) {
    exists.qty++;
  } else {
    CART.push({
        id: item.id,
        name: item.name,
        price: parseFloat(item.price),
        img: item.image || item.img,
        qty: 1
    });
  }

  saveCart();
  renderCart();
  notify(`${item.name} added to cart`, "success");
}

function removeItem(id) {
  CART = CART.filter(i => i.id != id);
  saveCart();
  renderCart();
}

function updateQty(id, q) {
  const p = CART.find(i => i.id == id);
  if (!p) return;
  p.qty = q < 1 ? 1 : q;
  saveCart();
  renderCart();
}

function renderCart() {
  const count = $('#cart-count');
  const box = $('#sidebar-items');
  const totalBox = $('#sidebar-total');

  const totalItems = CART.reduce((a, c) => a + c.qty, 0);
  const totalPrice = CART.reduce((a, c) => a + c.qty * c.price, 0);

  count.text(totalItems);
  box.empty();

  if (CART.length === 0) {
    box.html(`
      <div class="empty-cart">
        <i class="fas fa-shopping-cart"></i>
        <p>Your cart is empty</p>
      </div>
    `);
  } else {
    $.each(CART, function(i, item) {
      const div = $(`
        <div class="sidebar-item" data-item-id="${item.id}">
          <div class="item-image"><img src="${item.img}" alt="${item.name}" /></div>
          <div class="item-details">
            <h5>${item.name}</h5>
            <p>$${item.price.toFixed(2)} × ${item.qty}</p>
            <div class="quantity-controls">
              <button class="qty-decrease" data-item-id="${item.id}">-</button>
              <span class="quantity-value">${item.qty}</span>
              <button class="qty-increase" data-item-id="${item.id}">+</button>
            </div>
          </div>
          <button class="remove-btn" data-item-id="${item.id}">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      `);
      box.append(div);
    });
  }

  totalBox.text(`$${totalPrice.toFixed(2)}`);
}

function toggleCart() {
  $('#cart-sidebar').toggleClass('active');
}

function clearCart() {
  console.log("🧹 Clearing cart completely...");
  CART = [];
  saveCart();
  renderCart();
  console.log("✅ Cart cleared successfully");
}

function saveCart() {
  localStorage.setItem("CART", JSON.stringify(CART));
}

