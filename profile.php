<?php require_once 'inc/header.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$user_id");
    $_SESSION['user_name'] = $name;
    $_SESSION['message'] = "Profile updated successfully!";
    header("Location: profile.php");
    exit();
}

if(isset($_POST['change_password'])){
    $old = $_POST['old_password'];
    $new = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $check = $conn->query("SELECT password FROM users WHERE id=$user_id")->fetch_assoc();
    if(password_verify($old, $check['password'])){
        $conn->query("UPDATE users SET password='$new' WHERE id=$user_id");
        $_SESSION['message'] = "Password changed!";
    } else {
        $_SESSION['message'] = "Incorrect old password.";
    }
    header("Location: profile.php");
    exit();
}
?>
<h2>My Profile</h2>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Edit Profile</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Change Password</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Old Password</label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-warning">Change Password</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                Saved Addresses 
                <a href="manage_addresses.php" class="btn btn-sm btn-success float-end">Manage</a>
            </div>
            <div class="card-body">
                <?php
                $addresses = $conn->query("SELECT * FROM user_addresses WHERE user_id=$user_id ORDER BY is_default DESC");
                if($addresses->num_rows == 0): ?>
                    <p class="text-muted">No saved addresses. <a href="manage_addresses.php">Add one</a></p>
                <?php else: ?>
                    <ul class="list-group">
                    <?php while($addr = $addresses->fetch_assoc()): ?>
                        <li class="list-group-item">
                            <?php echo nl2br(htmlspecialchars($addr['address'])); ?><br>
                            <strong>Phone:</strong> <?php echo htmlspecialchars($addr['phone']); ?>
                            <?php if($addr['is_default']): ?> 
                                <span class="badge bg-primary">Default</span>
                            <?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>