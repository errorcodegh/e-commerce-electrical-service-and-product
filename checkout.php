<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
  header("Location: product.php");
  exit;
}

$user = $_SESSION['user'];
$userId = $user['id'];

// ✅ Fetch cart items
$stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cartItems as $item) {
  $total += $item['price'] * ($item['quantity'] ?? 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - ElectroHub</title>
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
  background-color: var(--bg-dark);
  color: var(--text-light);
}

/* HEADER */
header {
  background-color: var(--bg-light);
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #222;
  flex-wrap: wrap;
}

header h1 {
  font-size: 1.4rem;
  color: var(--primary);
  margin: 0;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

nav {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
  margin-top: 0.5rem;
}

nav a {
  color: var(--text-light);
  text-decoration: none;
  font-weight: 500;
}

nav a:hover {
  color: var(--primary);
}

.user-greet {
  font-weight: 600;
  font-size: 0.95rem;
}

/* MAIN CONTAINER */
.checkout-container {
  max-width: 900px;
  margin: 1.5rem auto;
  background-color: var(--bg-light);
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
}

.checkout-container h2 {
  text-align: center;
  color: var(--primary);
  margin-bottom: 1.2rem;
}

/* TABLE */
.checkout-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 1.2rem;
  overflow-x: auto;
}

.checkout-table th,
.checkout-table td {
  border-bottom: 1px solid #333;
  padding: 0.7rem;
  text-align: center;
  font-size: 0.95rem;
}

.checkout-table th {
  color: var(--primary);
}

.remove-btn {
  background: none;
  border: none;
  color: #e74c3c;
  font-size: 1.1rem;
  cursor: pointer;
  transition: transform 0.2s;
}

.remove-btn:hover {
  transform: scale(1.3);
}

/* SUMMARY */
.checkout-summary {
  text-align: center;
  padding-top: 1rem;
}

.checkout-summary h3 {
  font-size: 1.3rem;
  margin-bottom: 1rem;
  color: var(--primary);
}

/* BUTTONS */
.checkout-btn {
  display: inline-block;
  background-color: var(--primary);
  color: var(--bg-dark);
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 6px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.3s;
}

.checkout-btn:hover {
  background-color: #f5d547;
  transform: translateY(-2px);
}

.checkout-btn.secondary {
  background: none;
  border: 1px solid var(--primary);
  color: var(--primary);
  margin-left: 0.8rem;
}

.checkout-btn.secondary:hover {
  background-color: var(--primary);
  color: var(--bg-dark);
}

/* RESPONSIVE */
@media (max-width: 768px) {
  header {
    flex-direction: column;
    text-align: center;
  }

  nav {
    justify-content: center;
  }

  .checkout-container {
    padding: 1rem;
    margin: 1rem;
  }

  .checkout-table th,
  .checkout-table td {
    font-size: 0.85rem;
    padding: 0.5rem;
  }

  .checkout-summary h3 {
    font-size: 1.1rem;
  }

  .checkout-btn,
  .checkout-btn.secondary {
    width: 70%;
    margin: 0.4rem 0;
  }
}
</style>
</head>

<body>
<header>
  <h1><i class="fa-solid fa-bolt"></i> ElectroHub</h1>
  <nav>
    <a href="product.php">🛍 Back to Shop</a>
    <span class="user-greet">Hi, <?= htmlspecialchars($user['name']) ?> 👋</span>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="checkout-container">
  <h2>🧾 Checkout</h2>

  <?php if (empty($cartItems)): ?>
    <p style="text-align:center;">Your cart is empty. <a href="product.php" style="color: var(--primary);">Go shopping!</a></p>
  <?php else: ?>
    <table class="checkout-table">
      <thead>
        <tr>
          <th>Item</th>
          <th>Price ($)</th>
          <th>Qty</th>
          <th>Subtotal ($)</th>
          <th>Remove</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cartItems as $item): 
          $subtotal = $item['price'] * ($item['quantity'] ?? 1);
        ?>
        <tr>
          <td><?= htmlspecialchars($item['product_name']) ?></td>
          <td><?= number_format($item['price'], 2) ?></td>
          <td><?= $item['quantity'] ?? 1 ?></td>
          <td><?= number_format($subtotal, 2) ?></td>
          <td>
            <button class="remove-btn" data-id="<?= $item['id'] ?>">🗑</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="checkout-summary">
      <h3>Total: $<?= number_format($total, 2) ?></h3>

      <a href="confirmation.php" class="checkout-btn">✅ Confirm Order</a>
      <br><br>

      <a href="product.php" class="checkout-btn secondary">🔄 Continue Shopping</a>
    </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.remove-btn').forEach(button => {
  button.addEventListener('click', async (e) => {
    e.preventDefault();
    const row = button.closest('tr');
    const id = button.dataset.id;

    // Send remove request to server
    const res = await fetch('remove_from_cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({ id })
    });

    const result = await res.text();

    if (result.trim() === "ok" || result.includes("success")) {
      // Smoothly fade out and remove the row
      row.style.transition = "opacity 0.3s ease";
      row.style.opacity = "0";
      setTimeout(() => {
        row.remove();
        updateCartTotal();
      }, 300);

      showToast("🗑 Item removed");
    } else {
      showToast("⚠️ Could not remove item");
    }
  });
});

function updateCartTotal() {
  let total = 0;
  document.querySelectorAll('.checkout-table tbody tr').forEach(row => {
    const subtotalCell = row.querySelector('td:nth-child(4)');
    if (subtotalCell) {
      const value = parseFloat(subtotalCell.textContent.replace(/[^\d.]/g, ""));
      if (!isNaN(value)) total += value;
    }
  });

  const totalDisplay = document.querySelector('.checkout-summary h3');
  totalDisplay.textContent = `Total: $${total.toFixed(2)}`;

  // If cart becomes empty, display message
  if (document.querySelectorAll('.checkout-table tbody tr').length === 0) {
    document.querySelector('.checkout-container').innerHTML = `
      <p style="text-align:center;">Your cart is empty. 
      <a href="product.php" style="color: var(--primary);">Go shopping!</a></p>`;
  }
}

function showToast(message) {
  const toast = document.createElement('div');
  toast.textContent = message;
  toast.style.position = 'fixed';
  toast.style.bottom = '20px';
  toast.style.right = '20px';
  toast.style.background = 'var(--primary)';
  toast.style.color = 'var(--bg-dark)';
  toast.style.padding = '10px 16px';
  toast.style.borderRadius = '8px';
  toast.style.fontWeight = '600';
  toast.style.boxShadow = '0 2px 10px rgba(0,0,0,0.3)';
  toast.style.transition = 'opacity 0.3s ease';
  toast.style.zIndex = '9999';
  document.body.appendChild(toast);

  setTimeout(() => toast.style.opacity = '0', 2000);
  setTimeout(() => toast.remove(), 2500);
}
</script>


</body>
</html>
