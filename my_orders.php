<?php require_once 'inc/header.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY order_date DESC");
?>
<h2>My Orders</h2>
<?php if($orders->num_rows == 0): ?>
    <div class="alert alert-info">You haven't placed any orders yet. <a href="index.php">Start shopping</a></div>
<?php else: ?>
    <div class="row">
        <?php while($order = $orders->fetch_assoc()): 
            $display_status = $order['status'];
            if($order['status'] !== 'delivered' && $order['status'] !== 'cancelled'){
                $orderDate = strtotime($order['order_date']);
                if($orderDate !== false && time() - $orderDate >= 1800){
                    $display_status = 'delivered';
                    if($order['status'] !== 'delivered'){
                        $conn->query("UPDATE orders SET status='delivered' WHERE id=" . $order['id']);
                    }
                }
            }
        ?>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Order #<?php echo $order['id']; ?></h5>
                        <p class="card-text">
                            <strong>Date:</strong> <?php echo date('M d, Y h:i A', strtotime($order['order_date'])); ?><br>
                            <strong>Total:</strong> $<?php echo number_format($order['total_amount'], 2); ?><br>
                            <strong>Status:</strong> 
                            <span class="badge bg-<?php 
                                echo $display_status == 'delivered' ? 'success' : 
                                    ($display_status == 'preparing' ? 'primary' : 
                                    ($display_status == 'cancelled' ? 'danger' : 'warning')); 
                            ?>">
                                <?php echo ucfirst($display_status); ?>
                            </span>
                        </p>
                        <button class="btn btn-sm btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#order<?php echo $order['id']; ?>">
                            View Items
                        </button>
                        <a href="track_order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">Track Order</a>
                        <div class="collapse mt-2" id="order<?php echo $order['id']; ?>">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                                </thead>
                                <tbody>
                                <?php 
                                $items = $conn->query("SELECT * FROM order_items WHERE order_id = " . $order['id']);
                                while($item = $items->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                                        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                             </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>
<?php require_once 'inc/footer.php'; ?>