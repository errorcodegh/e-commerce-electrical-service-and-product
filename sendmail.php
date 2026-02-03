<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {

    // SMTP Setup
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "payclick67@gmail.com";
    $mail->Password = "lkhhmfkbmxtqzbmk";
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    // Sender and receiver
    $mail->setFrom("payclick67@gmail.com", "ElectroHub");
    $mail->addAddress("payclick67@gmail.com");

    // Read inputs safely
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $message = isset($_POST['message']) ? $_POST['message'] : '';
    $service = isset($_POST['service']) ? $_POST['service'] : 'Not Provided';
    $date = isset($_POST['date']) ? $_POST['date'] : 'Not Provided';
    $subject = isset($_POST['subject']) ? $_POST['subject'] : 'New Message';

    // Email content
    $mail->Subject = $subject;
    $mail->Body =
        "Name: $name\n" .
        "Email: $email\n" .
        "Service: $service\n" .
        "Date: $date\n\n" .
        "Message:\n$message";

    // Send mail
    $mail->send();

    echo "success";

} catch (Exception $e) {

    echo "Mailer Error: " . $mail->ErrorInfo;

}
