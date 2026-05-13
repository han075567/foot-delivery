<?php require_once 'admin_auth.php'; ?>
<h2>All Orders</h2>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr><th>Order ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php
    $orders = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.order_date DESC");
    while($order = $orders->fetch_assoc()):
    ?>
        <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
            <td>$<?php echo number_format($order['total_amount'],2); ?></td>
            <td>
                <span class="badge bg-<?php 
                    echo $order['status']=='delivered'?'success':
                        ($order['status']=='preparing'?'primary':
                        ($order['status']=='cancelled'?'danger':'warning'));
                ?>">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </td>
            <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
            <td>
                <form method="POST" class="d-flex gap-2">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <select name="status" class="form-select form-select-sm" style="width:130px">
                        <option value="pending" <?php if($order['status']=='pending') echo 'selected'; ?>>Pending</option>
                        <option value="preparing" <?php if($order['status']=='preparing') echo 'selected'; ?>>Preparing</option>
                        <option value="delivered" <?php if($order['status']=='delivered') echo 'selected'; ?>>Delivered</option>
                        <option value="cancelled" <?php if($order['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php
if(isset($_POST['update_status'])){
    $order_id = (int)$_POST['order_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
    header("Location: orders.php");
    exit();
}
?>
<?php require_once 'admin_footer.php'; ?>