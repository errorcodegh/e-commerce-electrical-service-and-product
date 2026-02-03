<?php
session_start();
include 'db.php';

if (!isset($_POST['id']) || !isset($_SESSION['user'])) {
  echo "error";
  exit;
}

$itemId = $_POST['id'];
$userId = $_SESSION['user']['id'];

$stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
if ($stmt->execute([$itemId, $userId])) {
  echo "ok";
} else {
  echo "error";
}
?>
