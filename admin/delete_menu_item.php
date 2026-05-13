<?php
require_once '../config/db.php';
session_start();
$id = (int)$_GET['id'];
$rest_id = (int)$_GET['rest_id'];
$conn->query("DELETE FROM menu_items WHERE id=$id");
header("Location: menu_items.php?rest_id=$rest_id");
exit();
?>