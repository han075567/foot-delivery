<?php require_once 'inc/header.php';
$order_id = (int)($_GET['id'] ?? 0);
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$order = $conn->query("SELECT * FROM orders WHERE id=$order_id AND user_id=".$_SESSION['user_id'])->fetch_assoc();
if(!$order) die("Order not found.");
$items = $conn->query("SELECT * FROM order_items WHERE order_id=$order_id");
?>
<h2>Order Confirmation</h2>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Thank you for your order!</h5>
        <p><strong>Order #:</strong> <?php echo $order_id; ?></p>
        <p><strong>Status:</strong> <span class="badge bg-warning"><?php echo $order['status']; ?></span></p>
        <p><strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'],2); ?></p>
        <p><strong>Delivery Address:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
        <hr>
        <h6>Order Items</h6>
        <ul>
        <?php while($item = $items->fetch_assoc()): ?>
            <li><?php echo htmlspecialchars($item['item_name']); ?> x <?php echo $item['quantity']; ?> = $<?php echo number_format($item['price'] * $item['quantity'],2); ?></li>
        <?php endwhile; ?>
        </ul>
        <a href="my_orders.php" class="btn btn-primary">View My Orders</a>
        <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>