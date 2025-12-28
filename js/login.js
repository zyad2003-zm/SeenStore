// ========================
//      Authentication Handlers
// ========================
function handleLogin(e) {
  e.preventDefault();
  const email = $('#login-email').val();
  const password = $('#login-password').val();

  // Clear previous errors
  if (typeof clearValidationError === 'function') {
    clearValidationError('#login-email');
    clearValidationError('#login-password');
  }

  // Client-side validation
  if (typeof validateLoginForm === 'function') {
    const validation = validateLoginForm(email, password);
    if (!validation.valid) {
      validation.errors.forEach(function(error) {
        if (typeof showValidationError === 'function') {
          showValidationError('#' + error.field, error.message);
        } else {
          notify(error.message, "error");
        }
      });
      return;
    }
  }

  $.ajax({
    url: 'login_db.php', // Using database version
    type: 'POST',
    data: { email: email, password: password },
    dataType: 'json',
    success: function(response) {
      if (response && response.success) {
        isLoggedIn = true;
        currentUser = { 
          email: email, 
          name: response.name,
          id: response.id || Math.floor(Math.random() * 1000)
        };
        localStorage.setItem("isLoggedIn", "true");
        localStorage.setItem("currentUser", JSON.stringify(currentUser));
        notify(`Welcome back, ${currentUser.name}!`, "success");
        $('#login-form')[0].reset();
        if (typeof updateHeader === 'function') {
          updateHeader();
        }
        if (typeof showPage === 'function') {
          setTimeout(() => showPage("products"), 1000);
        } else {
          // Force redirect to products page
          setTimeout(() => {
            window.location.href = 'index.html';
          }, 1000);
        }
      } else {
        const errorMsg = (response && response.error) ? response.error : "Login failed";
        notify(errorMsg, "error");
      }
    },
    error: function(xhr, status, error) {
      let errorMessage = "Login failed. Please try again.";
      
      // Try to parse error response
      if (xhr.responseText) {
        try {
          const errorResponse = JSON.parse(xhr.responseText);
          if (errorResponse.error) {
            errorMessage = errorResponse.error;
          }
        } catch (e) {
          // If not JSON, use the response text if available
          if (xhr.responseText.trim() !== '') {
            errorMessage = "Server error: " + xhr.responseText.substring(0, 100);
          }
        }
      }
      
      notify(errorMessage, "error");
      console.error("Login error:", status, error, xhr);
    }
  });
}

function handleRegister(e) {
  e.preventDefault();

  const name = $('#register-name').val();
  const email = $('#register-email').val();
  const password = $('#register-password').val();
  const confirmPassword = $('#confirm-password').val();

  // Clear previous errors
  if (typeof clearValidationError === 'function') {
    clearValidationError('#register-name');
    clearValidationError('#register-email');
    clearValidationError('#register-password');
    clearValidationError('#confirm-password');
  }

  // Client-side validation
  if (typeof validateRegisterForm === 'function') {
    const validation = validateRegisterForm({
      name: name,
      email: email,
      password: password,
      confirmPassword: confirmPassword
    });
    
    if (!validation.valid) {
      validation.errors.forEach(function(error) {
        if (typeof showValidationError === 'function') {
          showValidationError('#' + error.field, error.message);
        } else {
          notify(error.message, "error");
        }
      });
      return;
    }
  } else {
    // Fallback validation
    if (password !== confirmPassword) {
      notify("Passwords do not match.", "error");
      return;
    }
  }

  $.ajax({
    url: 'register_db.php', // Using database version
    type: 'POST',
    data: { 
        name: name, 
        email: email, 
        password: password,
        'confirm-password': confirmPassword
    },
    dataType: 'json',
    success: function(response) {
      if (response && response.success) {
        notify("Account Created! Redirecting to login...", "success");
        setTimeout(() => {
          window.location.href = 'login.html';
        }, 1500);
      } else {
        const errorMsg = (response && response.error) ? response.error : "Registration failed";
        notify(errorMsg, "error");
      }
    },
    error: function(xhr, status, error) {
      let errorMessage = "Registration failed. Please try again.";
      
      // Try to parse error response
      if (xhr.responseText) {
        try {
          const errorResponse = JSON.parse(xhr.responseText);
          if (errorResponse.error) {
            errorMessage = errorResponse.error;
          }
        } catch (e) {
          // If not JSON, use the response text if available
          if (xhr.responseText.trim() !== '') {
            errorMessage = "Server error: " + xhr.responseText.substring(0, 100);
          }
        }
      }
      
      notify(errorMessage, "error");
      console.error("Registration error:", status, error, xhr);
    }
  });
}

function handleLogout() {
  isLoggedIn = false;
  currentUser = null;
  localStorage.removeItem("isLoggedIn");
  localStorage.removeItem("currentUser");
  notify("Logged out successfully.", "success");
  
  updateHeader();
  $('#cart-sidebar').removeClass('active');
  
  // Force redirect to login page
  setTimeout(() => {
    window.location.href = 'login.html';
  }, 1000);
}

function updateHeader() {
  $('.auth-nav-item').remove(); 
  
  const cartBtn = $('#cart-btn');

  if (isLoggedIn && currentUser) {
    const userHtml = `
      <div class="header-link auth-nav-item">
        <i class="fas fa-user-circle"></i>
        <span>${currentUser.name}</span>
        <button class="logout-btn" style="margin-left:8px; background:none; border:none; color:white; cursor:pointer;">
          <i class="fas fa-sign-out-alt"></i>
        </button>
      </div>
    `;
    cartBtn.before(userHtml);
    $('[data-page="login"]').hide();
    
    // Add logout event listener
    $('.logout-btn').off('click').on('click', function(e) {
      e.preventDefault();
      handleLogout();
    });
  } else {
    $('[data-page="login"]').show();
    if ($('[data-page="login"]').length === 0) {
        const loginLink = `
            <a href="login.html" class="header-link auth-nav-item" data-page="login">
                <i class="fas fa-user"></i> Login / Register
            </a>
        `;
        cartBtn.before(loginLink);
    }
  }
}

function switchTab(tab) {
  console.log("🔄 switchTab called with:", tab);
  console.log("Login form:", $('#login-form').length);
  console.log("Register form:", $('#register-form').length);
  
  $('.auth-tab-btn').removeClass('active');
  $('#login-form, #register-form').hide();

  if (tab === "login") {
    console.log("✅ Showing login form");
    $(`[data-tab='login']`).addClass('active');
    $('#login-form').fadeIn();
  } else if (tab === "register") {
    console.log("✅ Showing register form");
    $(`[data-tab='register']`).addClass('active');
    $('#register-form').fadeIn();
  }
}

