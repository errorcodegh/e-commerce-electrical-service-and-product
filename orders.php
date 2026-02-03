<?php
session_start();
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

if (!$user) {
  header("Location: signin.php");
  exit();
}

$ordersFile = 'orders.json';
if (file_exists($ordersFile)) {
  $orders = json_decode(file_get_contents($ordersFile), true);
} else {
  $orders = [];
}

// Filter orders by logged-in user
$userOrders = array_filter($orders, fn($order) => $order['email'] === $user['email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Orders - ElectroHub</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #0d1117;
  color: #f8f8f8;
  margin: 0;
  padding: 0;
}
header {
  background: #161b22;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 2rem;
  box-shadow: 0 2px 10px rgba(0,0,0,0.3);
}
header h1 { color: #f1c40f; font-size: 1.5rem; }
nav a {
  color: #f8f8f8;
  text-decoration: none;
  margin-left: 1rem;
  font-weight: 500;
}
nav a:hover { color: #f1c40f; }

main {
  max-width: 900px;
  margin: 2rem auto;
  background: #161b22;
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.4);
}
h2 {
  text-align: center;
  color: #f1c40f;
}
.order {
  border-bottom: 1px solid rgba(255,255,255,0.1);
  margin-bottom: 1.5rem;
  padding-bottom: 1rem;
}
.order:last-child { border: none; }
.order-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: .5rem;
  color: #f1c40f;
  font-weight: 600;
}
.order-items {
  margin-left: 1rem;
}
.order-item {
  display: flex;
  justify-content: space-between;
  padding: .3rem 0;
}
.total {
  text-align: right;
  font-weight: 600;
  color: #f1c40f;
  margin-top: .5rem;
}
.no-orders {
  text-align: center;
  color: #aaa;
  margin-top: 2rem;
}
@media (max-width: 600px) {
  main { margin: 1rem; padding: 1rem; }
  .order-header { flex-direction: column; align-items: flex-start; }
}
</style>
</head>
<body>

<header>
  <h1><i class="fa-solid fa-bolt"></i> ElectroHub</h1>
  <nav>
    <a href="product.php">Shop</a>
    <a href="orders.php" style="color:#f1c40f;">My Orders</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<main>
  <h2>Your Order Summary</h2>

  <?php if (empty($userOrders)): ?>
    <div class="no-orders">You have not placed any orders yet.</div>
  <?php else: ?>
    <?php foreach ($userOrders as $order): ?>
      <div class="order">
        <div class="order-header">
          <span>Order ID: <?= htmlspecialchars($order['id']) ?></span>
          <span>Date: <?= htmlspecialchars($order['date']) ?></span>
        </div>
        <div class="order-items">
          <?php foreach ($order['items'] as $item): ?>
            <div class="order-item">
              <span><?= htmlspecialchars($item['name']) ?></span>
              <span>$<?= htmlspecialchars($item['price']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="total">Total: $<?= htmlspecialchars($order['total']) ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</main>

</body>
</html>
