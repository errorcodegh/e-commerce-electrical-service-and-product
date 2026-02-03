<?php
$host = 'localhost';
$db   = 'electrohub';  // <-- use the database name you created
$user = 'root';           // default XAMPP/WAMP username
$pass = '';               // leave blank unless you set a MySQL password

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
