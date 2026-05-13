<?php
session_start();
require_once 'config/db.php';
require_once 'stripe_config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$session_id = $_GET['session_id'] ?? '';
if(empty($session_id)){
    die("No session ID");
}
try {
    $session = \Stripe\Checkout\Session::retrieve($session_id);
    if($session->payment_status != 'paid'){
        die("Payment not completed.");
    }
} catch(Exception $e){
    die("Error verifying payment.");
}

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    header("Location: index.php");
    exit();
}
$ids = implode(',', array_keys($cart));
$result = $conn->query("SELECT * FROM menu_items WHERE id IN ($ids)");
$items = [];
$total = 0;
while($row = $result->fetch_assoc()){
    $row['qty'] = $cart[$row['id']];
    $items[] = $row;
    $total += $row['price'] * $row['qty'];
}
$user_id = $_SESSION['user_id'];
$address = $_SESSION['checkout_address'] ?? 'No address provided';
$phone = $_SESSION['checkout_phone'] ?? 'No phone';
$conn->begin_transaction();
try {
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, address, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $user_id, $total, $address, $phone);
    $stmt->execute();
    $order_id = $conn->insert_id;
    
    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, item_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
    foreach($items as $item){
        $stmt2->bind_param("iisdi", $order_id, $item['id'], $item['name'], $item['price'], $item['qty']);
        $stmt2->execute();
    }
    $conn->commit();
    unset($_SESSION['cart']);
    unset($_SESSION['checkout_address']);
    unset($_SESSION['checkout_phone']);
    header("Location: order_confirmation.php?id=$order_id");
    exit();
} catch(Exception $e){
    $conn->rollback();
    die("Order creation failed: " . $e->getMessage());
}
?>