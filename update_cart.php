<?php
session_start();
if(isset($_POST['update'])){
    foreach($_POST['qty'] as $id => $qty){
        $qty = (int)$qty;
        if($qty <= 0){
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
}
header("Location: cart.php");
?>