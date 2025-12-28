// ========================
//      Global Variables
// ========================
let STORE_ITEMS = [];
let CART = JSON.parse(localStorage.getItem("CART")) || [];
let selectedCategory = "all";
let searchKey = "";
let chosenPayment = "credit-card";
let currentPage = "products";

// ========================
//      User Authentication Variables
// ========================
let isLoggedIn = localStorage.getItem("isLoggedIn") === "true" || false;
let currentUser = JSON.parse(localStorage.getItem("currentUser")) || null;
let USERS = JSON.parse(localStorage.getItem("USERS")) || [
  { email: "demo@seenstore.com", password: "demo123", name: "Demo User" }
];




