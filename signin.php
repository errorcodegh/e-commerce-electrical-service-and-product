<?php
session_start();
include 'db.php'; // your PDO connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    if (empty($name) || empty($email) || empty($password) || empty($phone)) {
        die("<script>alert('⚠️ Please fill in all fields.'); window.history.back();</script>");
    }

    try {
        session_unset();

        // === USER IP ===
        $ip = $_SERVER['REMOTE_ADDR'];
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ipList[0]);
        }

        // === GEOLOCATION ===
        $geoData = @json_decode(file_get_contents("https://ipapi.co/{$ip}/json/"), true);
        $country = $geoData['country_name'] ?? 'Unknown';
        $city = $geoData['city'] ?? 'Unknown';

        // === CHECK USER (EMAIL ONLY for login) ===
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // ✅ Existing user
            if (password_verify($password, $user['password'])) {
                // Update location
                $update = $conn->prepare("UPDATE users SET ip_address = ?, city = ?, country = ? WHERE id = ?");
                $update->execute([$ip, $city, $country, $user['id']]);

                $_SESSION['user'] = $user;

                echo "<script>alert('✅ Welcome back, " . htmlspecialchars($user['name']) . " from {$city}, {$country}!'); window.location='product.php';</script>";
                exit;
            } else {
                die("<script>alert('❌ Incorrect password. Please try again.'); window.history.back();</script>");
            }

        } else {
            // 🆕 Create new user with phone number
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (name, email, phone, password, ip_address, city, country) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert->execute([$name, $email, $phone, $hashed, $ip, $city, $country]);

            $_SESSION['user'] = [
                'id' => $conn->lastInsertId(),
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'ip_address' => $ip,
                'city' => $city,
                'country' => $country
            ];

            echo "<script>
                alert('🎉 Account created successfully from {$city}, {$country}! Welcome, " . htmlspecialchars($name) . "!');
                window.location='product.php';
            </script>";
            exit;
        }

    } catch (PDOException $e) {
        die("<script>alert('Database error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>");
    }
}
?>
