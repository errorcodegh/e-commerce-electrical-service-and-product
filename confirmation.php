<?php
session_start();
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/phpmailer/src/Exception.php";
require __DIR__ . "/phpmailer/src/PHPMailer.php";
require __DIR__ . "/phpmailer/src/SMTP.php";

/*===========================
   CONFIGURATION  
===========================*/
$SMTP_USER = "payclick67@gmail.com";
$SMTP_PASS = "lkhhmfkbmxtqzbmk";   // GMAIL APP PASSWORD
$SMTP_HOST = "smtp.gmail.com";
$SMTP_PORT = 587;

$ADMIN_EMAIL = "payclick67@gmail.com";
$FROM_EMAIL  = $SMTP_USER;

$SHOP_NAME = "Newideas Store";
$SHOP_ADDRESS = "Lebanon, Ashaiman";
$SHOP_LAT = "5.6037";
$SHOP_LNG = "-0.1870";

$WHATSAPP_NUMBER = "233555508020";

/*===========================
   USER SESSION CHECK
===========================*/
if (!isset($_SESSION["user"])) {
    header("Location: product.php");
    exit;
}

$user = $_SESSION["user"];
$userId = $user["id"];
$userName = $user["name"];
$userEmail = $user["email"];
$userPhone = $user["phone"] ?? "";

/*===========================
   FETCH CART ITEMS
===========================*/
$stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cartItems as $item) {
    $qty = $item["quantity"] ?? 1;
    $total += $item["price"] * $qty;
}

/*===========================
   FORM SUBMIT (PLACE ORDER)
===========================*/
if ($_SERVER["REQUEST_METHOD"] === "POST" && count($cartItems) > 0) {

    $deliveryType = $_POST["delivery_type"] ?? "pickup";
    $deliveryAddress = trim($_POST["delivery_address"] ?? "");
    $latitude = trim($_POST["latitude"] ?? "");
    $longitude = trim($_POST["longitude"] ?? "");
    $phoneInput = trim($_POST["phone"] ?? $userPhone);

    try {
        $conn->beginTransaction();

        // ORDER TABLE
        $o = $conn->prepare("INSERT INTO orders (user_id, total, status, payment_status)
                             VALUES (?, ?, 'pending', 'unpaid')");
        $o->execute([$userId, $total]);
        $orderId = $conn->lastInsertId();

        // ORDER ITEMS
        $oi = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, quantity, subtotal)
                              VALUES (?, ?, ?, ?, ?)");
        foreach ($cartItems as $it) {
            $qty = $it["quantity"] ?? 1;
            $sub = $it["price"] * $qty;
            $oi->execute([$orderId, $it["product_name"], $it["price"], $qty, $sub]);
        }

        // DELIVERY DETAILS
        $d = $conn->prepare("INSERT INTO delivery_details (order_id, type, address, latitude, longitude)
                             VALUES (?, ?, ?, ?, ?)");
        $d->execute([
            $orderId,
            $deliveryType,
            $deliveryAddress ?: null,
            $latitude ?: null,
            $longitude ?: null
        ]);

        $conn->commit();
    }
    catch (Exception $e) {
        $conn->rollBack();
        die("Order error: " . $e->getMessage());
    }

    /*===========================
       EMAIL CONSTRUCTION
    ===========================*/
    $rows = "";
    foreach ($cartItems as $it) {
        $qty = $it["quantity"] ?? 1;
        $sub = number_format($it["price"] * $qty, 2);

        $rows .= "
            <tr>
                <td style='padding:8px;border-bottom:1px solid #eee'>" . htmlspecialchars($it["product_name"]) . "</td>
                <td style='padding:8px;border-bottom:1px solid #eee;text-align:right'>$" . number_format($it["price"],2) . "</td>
                <td style='padding:8px;border-bottom:1px solid #eee;text-align:center'>{$qty}</td>
                <td style='padding:8px;border-bottom:1px solid #eee;text-align:right'>\${$sub}</td>
            </tr>
        ";
    }

    // MAP BUTTONS
    if ($latitude && $longitude) {
        $locationButtons = "
            <a href='https://www.google.com/maps?q={$latitude},{$longitude}'
               target='_blank'
               style='background:#3498db;color:#fff;padding:10px 14px;border-radius:6px;text-decoration:none;margin-right:8px;'>📍 View Location</a>

            <a href='https://www.google.com/maps/dir/?api=1&destination={$latitude},{$longitude}'
               target='_blank'
               style='background:#27ae60;color:#fff;padding:10px 14px;border-radius:6px;text-decoration:none;'>🚗 Directions</a>
        ";
    } else {
        $locationButtons = "No live location provided";
    }

    $html = "
        <div style='font-family:Arial;padding:10px'>
            <h2 style='color:#f1c40f'>Order Receipt — {$SHOP_NAME}</h2>
            <p><strong>Order ID:</strong> {$orderId}</p>
            <p><strong>Name:</strong> {$userName}</p>
            <p><strong>Email:</strong> {$userEmail}</p>
            <p><strong>Phone:</strong> {$phoneInput}</p>

            <table style='width:100%;border-collapse:collapse;margin-top:10px'>
                <thead>
                    <tr>
                        <th style='text-align:left;color:#f1c40f;padding:8px;border-bottom:1px solid #ddd'>Item</th>
                        <th style='text-align:right;color:#f1c40f;padding:8px;border-bottom:1px solid #ddd'>Price</th>
                        <th style='text-align:center;color:#f1c40f;padding:8px;border-bottom:1px solid #ddd'>Qty</th>
                        <th style='text-align:right;color:#f1c40f;padding:8px;border-bottom:1px solid #ddd'>Subtotal</th>
                    </tr>
                </thead>
                <tbody>{$rows}</tbody>
                <tfoot>
                    <tr>
                        <td colspan='3' style='padding:8px;text-align:right;font-weight:bold'>TOTAL</td>
                        <td style='padding:8px;text-align:right;font-weight:bold'>\$" . number_format($total,2) . "</td>
                    </tr>
                </tfoot>
            </table>

            <h3 style='color:#f1c40f;margin-top:15px'>Delivery Information</h3>
            <p><strong>Method:</strong> " . ucfirst($deliveryType) . "</p>
            <p><strong>Address:</strong> " . ($deliveryAddress ?: "Not provided") . "</p>
            <p><strong>Location:</strong> {$locationButtons}</p>

            <hr>
            <p><strong>Pickup Location:</strong> {$SHOP_ADDRESS}</p>
            <p style='color:#c0392b'><strong>Payment:</strong> UNPAID</p>
        </div>
    ";

    /*===========================
       SEND EMAIL
    ===========================*/
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = $SMTP_USER;
        $mail->Password = $SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $SMTP_PORT;

        $mail->setFrom($FROM_EMAIL, $SHOP_NAME . " Orders");
        $mail->addAddress($ADMIN_EMAIL);
        $mail->addAddress($userEmail);

        $mail->isHTML(true);
        $mail->Subject = "Order #{$orderId} — {$SHOP_NAME}";
        $mail->Body = $html;

        $mail->send();

        $conn->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);

        echo "<script>alert('✅ Order sent successfully!');location.href='product.php';</script>";
        exit;

    } catch (Exception $e) {
        echo "<script>alert('❌ Order created but email failed.');location.href='product.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Confirm Order</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    font-family: Poppins, Arial;
    background:#0d1117;
    color:white;
    margin:0;
}
.container {
    max-width:900px;
    margin:auto;
    padding:18px;
}
.card {
    background:#161b22;
    padding:20px;
    border-radius:10px;
    box-shadow:0 6px 20px rgba(0,0,0,0.4);
}
h1, h2, h3 { color:#f1c40f; }
table { width:100%; border-collapse:collapse; margin-top:10px; }
th, td { padding:10px; border-bottom:1px solid #222; }
th { color:#f1c40f; }
.right { text-align:right; }
.btn {
    background:#f1c40f;
    padding:10px 16px;
    border-radius:6px;
    color:#000;
    font-weight:bold;
    border:none;
    cursor:pointer;
}
.btn.secondary {
    background:transparent;
    border:1px solid #f1c40f;
    color:#f1c40f;
}
input[type=text], input[type=tel] {
    width:100%;
    padding:10px;
    border-radius:6px;
    border:1px solid #333;
    background:#0d1117;
    color:white;
}
.delivery-box {
    background:#0d1117;
    padding:12px;
    border-radius:8px;
    border:1px solid #333;
}
</style>

<script>
function toggleDelivery(type){
    document.getElementById("deliveryFields").style.display =
        (type === "delivery") ? "block" : "none";
}

function captureLocation(){
    if (!navigator.geolocation) {
        alert("Geolocation not supported");
        return;
    }
    navigator.geolocation.getCurrentPosition(
        pos => {
            document.getElementById("latitude").value = pos.coords.latitude;
            document.getElementById("longitude").value = pos.coords.longitude;
            alert("📍 Location captured");
        },
        () => alert("Failed to get location")
    );
}

window.onload = ()=>{
    const s = document.querySelector("input[name='delivery_type']:checked");
    if (s) toggleDelivery(s.value);
};
</script>

</head>
<body>

<div class="container">
<div class="card">

<h1>Confirm Your Order</h1>

<?php if (count($cartItems) == 0): ?>
<p>Your cart is empty. <a href="product.php" style="color:#f1c40f">Go Shopping</a></p>
<?php else: ?>

<p>Hello <strong><?= htmlspecialchars($userName) ?></strong>, review your order and choose delivery option.</p>

<table>
    <thead>
        <tr><th>Item</th><th class="right">Price</th><th class="right">Qty</th><th class="right">Subtotal</th></tr>
    </thead>
    <tbody>
        <?php foreach ($cartItems as $it): ?>
        <?php $qty = $it["quantity"] ?? 1; ?>
        <tr>
            <td><?= htmlspecialchars($it["product_name"]) ?></td>
            <td class="right">$<?= number_format($it["price"],2) ?></td>
            <td class="right"><?= $qty ?></td>
            <td class="right">$<?= number_format($it["price"]*$qty,2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr><td colspan="3" class="right" style="font-weight:bold">TOTAL</td>
            <td class="right" style="font-weight:bold">$<?= number_format($total,2) ?></td></tr>
    </tfoot>
</table>

<form method="POST">
    <div class="delivery-box">
        <h3>Delivery Method</h3>

        <input type="radio" name="delivery_type" value="pickup" id="pickup" checked onchange="toggleDelivery('pickup')">
        <label for="pickup">Pickup</label><br>

        <input type="radio" name="delivery_type" value="delivery" id="delivery" onchange="toggleDelivery('delivery')">
        <label for="delivery">Deliver to my location</label>

        <div id="deliveryFields" style="display:none;margin-top:10px;">
            <label>Phone Number</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($userPhone) ?>">

            <label>Delivery Address</label>
            <input type="text" name="delivery_address">

            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <button type="button" class="btn secondary" onclick="captureLocation()">📍 Use GPS</button>
        </div>
    </div>

    <br>

    <button class="btn">✅ Place Order</button>
    <a href="product.php" class="btn secondary">⬅ Continue Shopping</a>
</form>

<br>

<h3>Pickup Location</h3>
<p><?= $SHOP_ADDRESS ?></p>
<iframe src="https://www.google.com/maps?q=<?= $SHOP_LAT ?>,<?= $SHOP_LNG ?>&z=15&output=embed"
        style="width:100%;height:280px;border-radius:8px;border:0;"></iframe>

<?php endif; ?>

</div>
</div>

<!-- WhatsApp Button -->
<a href="https://wa.me/<?= $WHATSAPP_NUMBER ?>?text=Hello%20I%20need%20help%20with%20my%20order"
   target="_blank"
   style="position:fixed;right:20px;bottom:20px;background:#25D366;padding:14px;border-radius:50%;font-size:24px;color:white;text-decoration:none;">💬</a>

</body>
</html>
