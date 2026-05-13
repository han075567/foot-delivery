<?php
session_start();
require_once 'config/db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$restaurant_id = (int)$_POST['restaurant_id'];
$rating = (int)$_POST['rating'];
$comment = $conn->real_escape_string($_POST['comment']);
$user_id = $_SESSION['user_id'];
$conn->query("INSERT INTO restaurant_reviews (restaurant_id, user_id, rating, comment) 
              VALUES ($restaurant_id, $user_id, $rating, '$comment')
              ON DUPLICATE KEY UPDATE rating=$rating, comment='$comment'");
header("Location: restaurant.php?id=$restaurant_id");
exit();
?>