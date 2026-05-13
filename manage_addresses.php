<?php require_once 'inc/header.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_address'])){
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    if($is_default){
        $conn->query("UPDATE user_addresses SET is_default=0 WHERE user_id=$user_id");
    }
    $conn->query("INSERT INTO user_addresses (user_id, address, phone, is_default) VALUES ($user_id, '$address', '$phone', $is_default)");
    $_SESSION['message'] = "Address added.";
    header("Location: manage_addresses.php");
    exit();
}

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM user_addresses WHERE id=$id AND user_id=$user_id");
    $_SESSION['message'] = "Address deleted.";
    header("Location: manage_addresses.php");
    exit();
}

if(isset($_GET['set_default'])){
    $id = (int)$_GET['set_default'];
    $conn->query("UPDATE user_addresses SET is_default=0 WHERE user_id=$user_id");
    $conn->query("UPDATE user_addresses SET is_default=1 WHERE id=$id AND user_id=$user_id");
    $_SESSION['message'] = "Default address updated.";
    header("Location: manage_addresses.php");
    exit();
}

$addresses = $conn->query("SELECT * FROM user_addresses WHERE user_id=$user_id ORDER BY is_default DESC");
?>
<h2>Manage Addresses</h2>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Add New Address</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_default" class="form-check-input" id="is_default">
                        <label class="form-check-label" for="is_default">Set as default address</label>
                    </div>
                    <button type="submit" name="add_address" class="btn btn-primary">Save Address</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <h4>Your Addresses</h4>
        <?php if($addresses->num_rows == 0): ?>
            <p class="text-muted">No addresses saved yet.</p>
        <?php else: ?>
            <?php while($addr = $addresses->fetch_assoc()): ?>
                <div class="card mb-2">
                    <div class="card-body">
                        <p><?php echo nl2br(htmlspecialchars($addr['address'])); ?><br>
                        <strong>Phone:</strong> <?php echo htmlspecialchars($addr['phone']); ?></p>
                        <?php if($addr['is_default']): ?>
                            <span class="badge bg-success">Default</span>
                        <?php endif; ?>
                        <div class="mt-2">
                            <?php if(!$addr['is_default']): ?>
                                <a href="?set_default=<?php echo $addr['id']; ?>" class="btn btn-sm btn-outline-secondary">Set as Default</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $addr['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this address?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
        <a href="profile.php" class="btn btn-secondary mt-3">Back to Profile</a>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>