<?php require_once 'admin_auth.php';
$id = (int)$_GET['id'];
$rest = $conn->query("SELECT * FROM restaurants WHERE id=$id")->fetch_assoc();
if(!$rest) die("Restaurant not found.");
$hasImageColumn = $conn->query("SHOW COLUMNS FROM restaurants LIKE 'image'")->num_rows > 0;
if(!$hasImageColumn){
    $conn->query("ALTER TABLE restaurants ADD image VARCHAR(255) DEFAULT 'default-rest.jpg'");
    $hasImageColumn = true;
}

if($_POST){
    $name = $_POST['name'];
    $cuisine = $_POST['cuisine'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $image = $rest['image'] ?? 'default-rest.jpg';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../uploads/menu/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $original_name = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $safe_name = preg_replace('/[^A-Za-z0-9_-]/', '_', $original_name);
        $image_name = time() . "_" . $safe_name . ($extension ? '.' . $extension : '');
        $target_file = $target_dir . $image_name;
        if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
            $image = $image_name;
        }
    }
    $conn->query("UPDATE restaurants SET name='$name', cuisine='$cuisine', address='$address', phone='$phone', image='$image' WHERE id=$id");
    $_SESSION['message'] = "Restaurant updated.";
    header("Location: restaurants.php");
    exit();
}
?>
<h2>Edit Restaurant</h2>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($rest['name']); ?>" required></div>
    <div class="mb-3"><label>Cuisine</label><input type="text" name="cuisine" class="form-control" value="<?php echo htmlspecialchars($rest['cuisine']); ?>" required></div>
    <div class="mb-3"><label>Address</label><textarea name="address" class="form-control" required><?php echo htmlspecialchars($rest['address']); ?></textarea></div>
    <div class="mb-3"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($rest['phone']); ?>"></div>
    <?php if(!empty($rest['image'])): ?>
        <div class="mb-3">
            <label>Current Image</label>
            <div><img src="../uploads/menu/<?php echo rawurlencode($rest['image']); ?>" style="max-width:220px; display:block; border-radius:10px;"></div>
        </div>
    <?php endif; ?>
    <div class="mb-3"><label>Change Image</label><input type="file" name="image" class="form-control"></div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="restaurants.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require_once 'admin_footer.php'; ?>