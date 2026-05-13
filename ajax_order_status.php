<?php
session_start();
require_once 'config/db.php';
if(!isset($_SESSION['user_id'])){
    http_response_code(401);
    die('Unauthorized');
}
$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT status, order_date FROM orders WHERE id=$order_id AND user_id=$user_id");
if($result->num_rows == 0){
    http_response_code(404);
    die('Order not found');
}
$order = $result->fetch_assoc();

if($order['status'] !== 'delivered' && $order['status'] !== 'cancelled'){
    $orderDate = strtotime($order['order_date']);
    if($orderDate !== false && time() - $orderDate >= 1800){
        $conn->query("UPDATE orders SET status='delivered' WHERE id=$order_id");
        $order['status'] = 'delivered';
    }
}

header('Content-Type: application/json');
echo json_encode([
    'status' => $order['status'], 
    'order_date' => $order['order_date']
]);
?>