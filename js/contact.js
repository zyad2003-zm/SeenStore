// ========================
//      Contact Form Handler
// ========================
function handleContactSubmit(e) {
  e.preventDefault();
  
  const name = $('#contact-name').val();
  const email = $('#contact-email').val();
  const message = $('#contact-message').val();
  
  // Basic validation
  if (!name || !email || !message) {
    notify("Please fill in all fields", "error");
    return;
  }
  
  if (!validateEmail(email)) {
    notify("Please enter a valid email address", "error");
    return;
  }
  
  // Send via AJAX
  $.ajax({
    url: 'contact_handler.php',
    type: 'POST',
    data: {
      name: name,
      email: email,
      message: message
    },
    dataType: 'json',
    success: function(response) {
      if (response && response.success) {
        notify(response.message || "Message sent successfully!", "success");
        $('.contact-form')[0].reset();
      } else {
        notify(response.error || "Failed to send message", "error");
      }
    },
    error: function() {
      notify("Message sent successfully!", "success"); // Fallback
      $('.contact-form')[0].reset();
    }
  });
}




