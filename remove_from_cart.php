<?php
session_start();
if(isset($_GET['id'])){
    unset($_SESSION['cart'][(int)$_GET['id']]);
}
header("Location: cart.php");
?>