<?php
session_start();
require_once 'config/db.php';

function isAjaxRequest() {
    return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
        || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);
}

$ajax = isAjaxRequest();
$response = ['success' => false, 'message' => '', 'cart_count' => isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['item_id'])){
    $item_id = (int)$_POST['item_id'];
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    $result = $conn->query("SELECT restaurant_id FROM menu_items WHERE id=$item_id");
    if($result->num_rows == 0){
        $response['message'] = 'Item not found.';
        if($ajax){
            header('Content-Type: application/json');
            echo json_encode($response);
            exit();
        }
        $_SESSION['message'] = $response['message'];
        header('Location: index.php');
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
            $response['message'] = 'Cart cleared: you can only order from one restaurant at a time. Adding the new item now.';
        }
    }

    if(isset($_SESSION['cart'][$item_id])){
        $_SESSION['cart'][$item_id] += $quantity;
    } else {
        $_SESSION['cart'][$item_id] = $quantity;
    }

    $response['success'] = true;
    $response['message'] = $response['message'] ?: 'Item added to cart.';
    $response['cart_count'] = array_sum($_SESSION['cart']);

    if($ajax){
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    $_SESSION['message'] = $response['message'];
    header('Location: cart.php');
    exit();
}

if($ajax){
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

header('Location: index.php');
exit();
?>