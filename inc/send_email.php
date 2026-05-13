<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

function sendOrderEmail($to_email, $order_id, $total, $status, $address){
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com';
        $mail->Password   = 'your_app_password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        $mail->setFrom('no-reply@fooddelivery.com', 'Food Delivery');
        $mail->addAddress($to_email);
        $mail->isHTML(true);
        $mail->Subject = "Order #$order_id Confirmation";
        $mail->Body    = "
            <h2>Thank you for your order!</h2>
            <p><strong>Order ID:</strong> $order_id</p>
            <p><strong>Total:</strong> $$total</p>
            <p><strong>Status:</strong> $status</p>
            <p><strong>Delivery Address:</strong> $address</p>
            <p>We will notify you when your order is prepared.</p>
            <br><a href='http://localhost/food_delivery/track_order.php?id=$order_id'>Track your order</a>
        ";
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>