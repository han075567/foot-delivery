<?php
session_start();
require_once 'config/db.php';
require_once 'stripe_config.php';

if(!isset($_SESSION['user_id'])){
    die(json_encode(['error' => 'Login required']));
}
$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    die(json_encode(['error' => 'Cart empty']));
}
$ids = implode(',', array_keys($cart));
$result = $conn->query("SELECT * FROM menu_items WHERE id IN ($ids)");
$line_items = [];
while($item = $result->fetch_assoc()){
    $line_items[] = [
        'price_data' => [
            'currency' => 'usd',
            'product_data' => ['name' => $item['name']],
            'unit_amount' => (int)($item['price'] * 100),
        ],
        'quantity' => $cart[$item['id']],
    ];
}
$checkout_session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => $line_items,
    'mode' => 'payment',
    'success_url' => 'http://localhost/food_delivery/checkout_success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => 'http://localhost/food_delivery/cart.php',
]);
header('Content-Type: application/json');
echo json_encode(['id' => $checkout_session->id]);
?>