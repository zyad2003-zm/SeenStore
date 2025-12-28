// ========================
//      Utilities
// ========================
function saveCart() {
  localStorage.setItem("CART", JSON.stringify(CART));
}

function notify(msg, type = "success") {
  const colors = { success: "#2ecc71", error: "#e74c3c", warning: "#f1c40f", info: "#3498db" };
  const color = colors[type] || colors.success;

  const div = $(`<div class="notification" style="background:${color}">${msg}</div>`);
  $('#notification-container').append(div);

  setTimeout(() => {
    div.fadeOut(300, function() { $(this).remove(); });
  }, 2500);
}




