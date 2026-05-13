<?php
session_start();
require_once 'config/db.php';

header('Content-Type: application/json');

if(!isset($_POST['item_id'])){
    echo json_encode(['success' => false, 'message' => 'Missing item ID']);
    exit();
}

$item_id = (int)$_POST['item_id'];
$quantity = max(1, (int)$_POST['quantity']);

$query = "SELECT restaurant_id FROM menu_items WHERE id=$item_id";
$result = $conn->query($query);
if($result->num_rows == 0){
    echo json_encode(['success' => false, 'message' => 'Item not found']);
    exit();
}
$item = $result->fetch_assoc();
$new_rest_id = $item['restaurant_id'];

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    $cart_item_ids = array_keys($_SESSION['cart']);
    $ids_str = implode(',', $cart_item_ids);
    $res_query = "SELECT DISTINCT restaurant_id FROM menu_items WHERE id IN ($ids_str)";
    $res_result = $conn->query($res_query);
    $existing_rest_ids = [];
    while($row = $res_result->fetch_assoc()){
        $existing_rest_ids[] = $row['restaurant_id'];
    }
    $existing_rest_ids = array_unique($existing_rest_ids);
    if(count($existing_rest_ids) == 1 && $existing_rest_ids[0] != $new_rest_id){
        $_SESSION['cart'] = [];
        echo json_encode(['success' => false, 'message' => 'Cart cleared: You can only order from one restaurant at a time.']);
        exit();
    }
}

if(isset($_SESSION['cart'][$item_id])){
    $_SESSION['cart'][$item_id] += $quantity;
} else {
    $_SESSION['cart'][$item_id] = $quantity;
}

$total_items = array_sum($_SESSION['cart']);
echo json_encode(['success' => true, 'cart_count' => $total_items]);
?>