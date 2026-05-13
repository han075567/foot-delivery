<?php
require_once '../config/db.php';
session_start();
$id = (int)$_GET['id'];
$conn->query("DELETE FROM restaurants WHERE id=$id");
header("Location: restaurants.php");
exit();
?>