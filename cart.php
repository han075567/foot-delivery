<?php require_once 'inc/header.php';
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
if(!empty($cart)){
    $ids = implode(',', array_keys($cart));
    $result = $conn->query("SELECT * FROM menu_items WHERE id IN ($ids)");
    while($row = $result->fetch_assoc()){
        $row['qty'] = $cart[$row['id']];
        $items[] = $row;
        $total += $row['price'] * $row['qty'];
    }
}
?>
<div class="container mt-4">
    <h2 class="mb-4">🛒 Your Cart</h2>
    <?php if(empty($items)): ?>
        <div class="alert alert-info text-center">Your cart is empty. <a href="index.php">Start shopping →</a></div>
    <?php else: ?>
        <form method="POST" action="update_cart.php">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark">
                        <tr><th>Item</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?> </td>
                            <td>$<?php echo number_format($item['price'],2); ?> </td>
                            <td><input type="number" name="qty[<?php echo $item['id']; ?>]" value="<?php echo $item['qty']; ?>" min="0" class="form-control form-control-sm" style="width:80px"></td>
                            <td>$<?php echo number_format($item['price'] * $item['qty'],2); ?> </td>
                            <td><a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger">✕ Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <th colspan="3" class="text-end">Total</th>
                            <th colspan="2">$<?php echo number_format($total,2); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <a href="index.php" class="btn btn-secondary">← Continue Shopping</a>
                <div>
                    <button type="submit" name="update" class="btn btn-warning me-2">⟳ Update Cart</button>
                    <a href="checkout.php" class="btn btn-success">Proceed to Checkout →</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php require_once 'inc/footer.php'; ?>