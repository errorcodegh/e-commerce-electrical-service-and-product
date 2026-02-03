<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user'])) {
        http_response_code(403);
        echo json_encode(["error" => "User not logged in"]);
        exit;
    }

    $userId = $_SESSION['user']['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    // Check if item already exists in cart
    $check = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_name = ?");
    $check->execute([$userId, $name]);
    $existing = $check->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        // Update quantity if already in cart
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
        $update->execute([$existing['id']]);
    } else {
        // Insert new item
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_name, price) VALUES (?, ?, ?)");
        $insert->execute([$userId, $name, $price]);
    }

    echo json_encode(["status" => "success"]);
}
?>
