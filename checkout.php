<?php
require_once 'inc/header.php';

if(!isset($_SESSION['user_id'])){
    $_SESSION['message'] = "Please login to checkout";
    header("Location: login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    header("Location: cart.php");
    exit();
}

$ids = implode(',', array_keys($cart));
$result = $conn->query("SELECT * FROM menu_items WHERE id IN ($ids)");
$items = [];
$total = 0;
while($row = $result->fetch_assoc()){
    $row['qty'] = $cart[$row['id']];
    $items[] = $row;
    $total += $row['price'] * $row['qty'];
}

$user_id = $_SESSION['user_id'];
$saved_addresses = $conn->query("SELECT * FROM user_addresses WHERE user_id = $user_id ORDER BY is_default DESC");

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])){
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, address, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("idss", $user_id, $total, $address, $phone);
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, item_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
        foreach($items as $item){
            $stmt2->bind_param("iisdi", $order_id, $item['id'], $item['name'], $item['price'], $item['qty']);
            $stmt2->execute();
        }
        $conn->commit();
        unset($_SESSION['cart']);
        header("Location: order_confirmation.php?id=$order_id");
        exit();
    } catch(Exception $e){
        $conn->rollback();
        $_SESSION['message'] = "Order failed: " . $e->getMessage();
        header("Location: checkout.php");
        exit();
    }
}
?>
<div class="container mt-4">
    <h2 class="mb-4">📦 Checkout</h2>
    <form method="POST">
        <?php if($saved_addresses->num_rows > 0): ?>
        <div class="mb-3">
            <label class="form-label">Select a saved address</label>
            <select id="saved_address_select" class="form-select">
                <option value="">-- Choose an address --</option>
                <?php while($addr = $saved_addresses->fetch_assoc()): ?>
                <option value="<?php echo htmlspecialchars($addr['address']); ?>" 
                        data-phone="<?php echo htmlspecialchars($addr['phone']); ?>">
                    <?php echo htmlspecialchars(substr($addr['address'], 0, 50)) . '...'; ?>
                    <?php if($addr['is_default']) echo '(Default)'; ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>
        <?php endif; ?>
        
        <div class="mb-3">
            <label for="address" class="form-label">Delivery Address</label>
            <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
        </div>
        
        <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="text" name="phone" id="phone" class="form-control" required>
        </div>
        
        <h4 class="mt-4">Order Summary</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                <?php foreach($items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?> </td>
                        <td><?php echo $item['qty']; ?> </td>
                        <td>$<?php echo number_format($item['price'],2); ?> </td>
                        <td>$<?php echo number_format($item['price'] * $item['qty'],2); ?> </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-active">
                        <th colspan="3" class="text-end">Total</th>
                        <th>$<?php echo number_format($total,2); ?></th>
                    </table>
                </tfoot>
            </table>
        </div>
        
        <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-4">
            <a href="cart.php" class="btn btn-secondary me-md-2">← Back to Cart</a>
            <button type="submit" name="place_order" class="btn btn-success">✓ Place Order</button>
        </div>
    </form>
</div>

<script>
const select = document.getElementById('saved_address_select');
if(select){
    select.addEventListener('change', function(){
        const opt = this.options[this.selectedIndex];
        if(opt.value){
            document.getElementById('address').value = opt.value;
            document.getElementById('phone').value = opt.dataset.phone || '';
        }
    });
}
</script>
<?php require_once 'inc/footer.php'; ?>