<?php
session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : ['name' => 'Guest', 'email' => 'guest@example.com'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Summary | ElectroHub</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
  --primary: #f1c40f;
  --bg-dark: #0d1117;
  --bg-light: #161b22;
  --text-light: #f8f8f8;
}
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: var(--bg-dark);
  color: var(--text-light);
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  padding: 2rem;
}
.container {
  background: var(--bg-light);
  padding: 2rem;
  border-radius: 10px;
  width: 100%;
  max-width: 700px;
  box-shadow: 0 0 10px rgba(0,0,0,0.4);
}
h1 {
  color: var(--primary);
  text-align: center;
}
.user-info {
  background: var(--bg-dark);
  padding: 1rem;
  border-radius: 8px;
  margin-bottom: 1.5rem;
}
.user-info p {
  margin: 0.3rem 0;
}
.order-list {
  background: #1d232b;
  border-radius: 8px;
  padding: 1rem;
  margin-bottom: 1rem;
}
.order-item {
  display: flex;
  justify-content: space-between;
  border-bottom: 1px solid #333;
  padding: 0.5rem 0;
}
.order-total {
  text-align: right;
  font-weight: bold;
  color: var(--primary);
  margin-top: 1rem;
}
.confirm-btn {
  background: var(--primary);
  color: var(--bg-dark);
  border: none;
  padding: 0.8rem 1.5rem;
  font-weight: bold;
  cursor: pointer;
  border-radius: 8px;
  width: 100%;
  transition: 0.3s;
}
.confirm-btn:hover {
  background: #d4ac0d;
}
.back-btn {
  display: block;
  text-align: center;
  margin-top: 1rem;
  color: var(--primary);
  text-decoration: none;
}
</style>
</head>
<body>

<div class="container">
  <h1>Order Summary</h1>
  
  <div class="user-info">
    <h3><i class="fa-solid fa-user"></i> Customer Info</h3>
    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
  </div>

  <div class="order-list" id="orderList"></div>

  <div class="order-total" id="orderTotal">Total: $0</div>
  <button class="confirm-btn" onclick="confirmOrder()">✅ Confirm Order</button>
  <a href="product.php" class="back-btn">← Back to Store</a>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const orderList = document.getElementById("orderList");
  const orderTotal = document.getElementById("orderTotal");

  let total = 0;
  orderList.innerHTML = "";

  if (cart.length === 0) {
    orderList.innerHTML = "<p>No items in your cart.</p>";
  } else {
    cart.forEach(item => {
      total += item.price;
      orderList.innerHTML += `
        <div class="order-item">
          <span>${item.name}</span>
          <span>$${item.price}</span>
        </div>`;
    });
  }
  orderTotal.innerText = `Total: $${total}`;
});

function confirmOrder() {
  localStorage.removeItem("cart");
  alert("✅ Your order has been successfully placed!");
  window.location.href = "product.php";
}
</script>

</body>
</html>
