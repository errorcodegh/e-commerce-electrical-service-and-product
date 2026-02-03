<?php
session_start();
include 'db.php';
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>ElectroHub Store</title>
<link rel="stylesheet" href="product.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
<header>
  <h1><i class="fa-solid fa-bolt"></i> ElectroHub</h1>
  <nav>
    <a href="electrotest.html">Home</a>
    <?php if ($user): ?>
      <span class="user-greet">Hi, <?= htmlspecialchars($user['name']) ?> 👋</span>
      <a href="checkout.php"><i class="fa-solid fa-cart-shopping"></i> <span id="cartCount" class="cart-badge">0</span></a>

      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="#" id="signin-btn">Sign In</a>
    <?php endif; ?>
   
  </nav>
</header>

<div class="main-content" id="mainContent">
  <div class="search-bar">
    <input type="text" id="search" placeholder="Search products...">
  </div>

  <div class="categories">
    <button id="btn-all" class="active">All</button>
    <button onclick="filterCategory('lighting', this)">Lighting</button>
    <button onclick="filterCategory('tools', this)">Tools</button>
    <button onclick="filterCategory('wiring', this)">Wiring</button>
    <button onclick="filterCategory('appliances', this)">Appliances</button>
  </div>

  <section class="store" id="store"></section>
</div>

<!-- Pagination --><br><br><br><br><br>
<div class="pagination">
  <button id="prevBtn" onclick="prevPage()">Prev</button>
  <span id="pageInfo">Page 1 of 1</span>
  <button id="nextBtn" onclick="nextPage()">Next</button>
</div>

<!-- Cart Sidebar -->
<div class="cart-sidebar" id="cartSidebar">
  <div class="cart-header">🛒 Your Cart</div>
  <div class="cart-items" id="cartItems"></div>
  <div class="cart-total" id="cartTotal">Total: $0</div>
  <button class="cart-btn" onclick="checkout()">Checkout</button><br>
  <button class="cart-btn" onclick="toggleCart()">Close</button>
</div>

<!-- Sign In / Sign Up Modal -->
<div class="modal-overlay" id="modal">
  <div class="modal">
    <h2>Sign In / Sign Up</h2>
    <form id="signinForm" method="POST" action="signin.php">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="tel" name="phone" placeholder="Phone Number (WhatsApp)" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Continue</button>
      <button type="button" id="closeModal">Cancel</button>
    </form>
  </div>
</div>

</body>
</html>

<script>
const loggedIn = <?= $user ? 'true' : 'false' ?>;

const products = [
  { name: "LED Bulb", price: 5, category: "lighting", img: "https://images.unsplash.com/photo-1607860108855-0e90a0c9c046?auto=format&fit=crop&w=700&q=60" },
  { name: "Ceiling Fan", price: 45, category: "appliances", img: "https://images.unsplash.com/photo-1622547748225-4c3b56522b67?auto=format&fit=crop&w=800&q=60" },
  { name: "Electric Drill", price: 80, category: "tools", img: "https://images.unsplash.com/photo-1597006163336-c38e8f3dcdf4?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wall Socket", price: 12, category: "wiring", img: "https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=60" },
  { name: "Circuit Breaker", price: 25, category: "tools", img: "https://images.unsplash.com/photo-1632151973782-22ecf2f1d83e?auto=format&fit=crop&w=800&q=60" },
  { name: "Tube Light", price: 18, category: "lighting", img: "https://images.unsplash.com/photo-1616627985855-3b883b3a4d6d?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
  { name: "Wire Roll", price: 30, category: "wiring", img: "https://images.unsplash.com/photo-1564078516393-cf04bd966897?auto=format&fit=crop&w=800&q=60" },
];

let currentPage = 1;
const itemsPerPage = 12;
let filteredProducts = [...products];
let cart = [];

// ===== Load Cart =====
async function loadCart() {
  const res = await fetch("fetch_cart.php");
  cart = await res.json();
  updateCart();
}

// ===== Display Products =====
function displayProducts(list) {
  const store = document.getElementById('store');
  store.innerHTML = "";

  const start = (currentPage - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  const paginatedItems = list.slice(start, end);

  if (paginatedItems.length === 0) {
    store.innerHTML = "<p>No products found.</p>";
    updatePagination(list);
    return;
  }

  paginatedItems.forEach(p => {
    store.innerHTML += `
      <div class="product" data-category="${p.category}">
        <img src="${p.img}" alt="${p.name}">
        <div class="product-content">
          <h3>${p.name}</h3>
          <p>$${p.price}</p>
          <button onclick="addToCart('${p.name}', ${p.price})">Add to Cart</button>
        </div>
      </div>`;
  });

  updatePagination(list);
}

// ===== Update Pagination =====
function updatePagination(list) {
  const totalPages = Math.ceil(list.length / itemsPerPage);
  const pageInfo = document.getElementById("pageInfo");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");

  pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
  prevBtn.disabled = currentPage === 1;
  nextBtn.disabled = currentPage === totalPages;
}

function nextPage() {
  const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
  if (currentPage < totalPages) {
    currentPage++;
    displayProducts(filteredProducts);
  }
}

function prevPage() {
  if (currentPage > 1) {
    currentPage--;
    displayProducts(filteredProducts);
  }
}

// ===== Category Filter =====
function filterCategory(category, btn) {
  document.querySelectorAll(".categories button").forEach(b => b.classList.remove("active"));
  btn.classList.add("active");
  filteredProducts = category === "all" ? products : products.filter(p => p.category === category);
  currentPage = 1;
  displayProducts(filteredProducts);
}

// ===== Add to Cart =====
async function addToCart(name, price) {
  if (!loggedIn) {
    document.getElementById("modal").classList.add("active");
    return;
  }

  await fetch("add_to_cart.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `name=${encodeURIComponent(name)}&price=${price}`
  });

  await loadCart();
  toggleCart(true);
}

// ===== Remove from Cart =====
async function removeFromCart(id) {
  await fetch("remove_from_cart.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `id=${id}`
  });
  loadCart();
}

// ===== Update Cart Sidebar =====
function updateCart() {
  const cartItems = document.getElementById("cartItems");
  const cartTotal = document.getElementById("cartTotal");
  const cartCount = document.getElementById("cartCount");

  cartItems.innerHTML = "";
  let total = 0;

  cart.forEach(item => {
    const subtotal = item.price * (item.quantity ?? 1);
    total += subtotal;
    cartItems.innerHTML += `
      <div class="cart-item">
        <span>${item.product_name}</span>
        <span>$${item.price} × ${item.quantity ?? 1}
          <button onclick="removeFromCart(${item.id})">❌</button>
        </span>
      </div>
    `;
  });

  cartTotal.textContent = `Total: $${total.toFixed(2)}`;
  cartCount.textContent = cart.length;
}

// ===== Checkout =====
async function checkout() {
  if (!loggedIn) return alert("Please sign in first!");
  if (cart.length === 0) return alert("Your cart is empty!");
  // ✅ Show success message
  alert("✅ Order placed successfully! Redirecting to order confirmation...");

  // 🕒 Wait 2 seconds, then redirect
  setTimeout(() => {
    window.location.href = "checkout.php";
  }, 2000);

  toggleCart();
}

// ===== Toggle Cart Sidebar =====
function toggleCart(forceOpen = false) {
  const sidebar = document.getElementById("cartSidebar");
  if (forceOpen) sidebar.classList.add("active");
  else sidebar.classList.toggle("active");
}

// ===== Search Products =====
document.getElementById('search').addEventListener('input', e => {
  const term = e.target.value.toLowerCase();
  filteredProducts = products.filter(p => p.name.toLowerCase().includes(term));
  currentPage = 1;
  displayProducts(filteredProducts);
});

// ===== Modal Controls =====
document.getElementById("signin-btn")?.addEventListener("click", () => {
  document.getElementById("modal").classList.add("active");
});
document.getElementById("closeModal").addEventListener("click", () => {
  document.getElementById("modal").classList.remove("active");
});

// ===== Initial Load =====
document.addEventListener("DOMContentLoaded", () => {
  displayProducts(filteredProducts);
  loadCart();
  document.getElementById("btn-all").addEventListener("click", () => filterCategory('all', document.getElementById("btn-all")));
});
</script>
