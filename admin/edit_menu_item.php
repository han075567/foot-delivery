<?php require_once 'admin_auth.php';
$id = (int)$_GET['id'];
$item = $conn->query("SELECT * FROM menu_items WHERE id=$id")->fetch_assoc();
if(!$item) die("Item not found.");

$hasImageColumn = $conn->query("SHOW COLUMNS FROM menu_items LIKE 'image'")->num_rows > 0;
if(!$hasImageColumn){
    $conn->query("ALTER TABLE menu_items ADD image VARCHAR(255) DEFAULT 'default-item.jpg'");
    $hasImageColumn = true;
}

if($_POST){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = (float)$_POST['price'];
    $image = $item['image'] ?? 'default-item.png';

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

    $conn->query("UPDATE menu_items SET name='$name', description='$desc', price=$price, image='$image' WHERE id=$id");
    header("Location: menu_items.php?rest_id=".$item['restaurant_id']);
    exit();
}
?>
<h2>Edit Menu Item</h2>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($item['name']); ?>" required></div>
    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?php echo htmlspecialchars($item['description']); ?></textarea></div>
    <div class="mb-3"><label>Price ($)</label><input type="number" step="0.01" name="price" class="form-control" value="<?php echo $item['price']; ?>" required></div>
    <?php if(!empty($item['image'])): ?>
        <div class="mb-3">
            <label>Current Image</label>
            <div><img src="../uploads/menu/<?php echo htmlspecialchars($item['image']); ?>" style="max-width:220px; display:block; border-radius:10px;"></div>
        </div>
    <?php endif; ?>
    <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="menu_items.php?rest_id=<?php echo $item['restaurant_id']; ?>" class="btn btn-secondary">Cancel</a>
</form>
<?php require_once 'admin_footer.php'; ?>