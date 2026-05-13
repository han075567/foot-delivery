<?php require_once 'admin_auth.php';

$rest_id = 0;
$error = '';
$restaurants = $conn->query("SELECT * FROM restaurants ORDER BY name ASC");

$hasImageColumn = $conn->query("SHOW COLUMNS FROM menu_items LIKE 'image'")->num_rows > 0;
if(!$hasImageColumn){
    $conn->query("ALTER TABLE menu_items ADD image VARCHAR(255) DEFAULT 'default-item.jpg'");
    $hasImageColumn = true;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $rest_id = (int)($_POST['restaurant_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $image = 'default-item.jpg';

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

    if($rest_id <= 0){
        $error = 'Please select a restaurant.';
    } elseif($name === ''){
        $error = 'Please enter a name for the menu item.';
    } elseif($price <= 0){
        $error = 'Please enter a valid price.';
    } else {
        $stmt = $conn->prepare("INSERT INTO menu_items (restaurant_id, name, description, price, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issds", $rest_id, $name, $desc, $price, $image);
        if($stmt->execute()){
            header("Location: menu_items.php?rest_id=$rest_id");
            exit();
        }
        $error = 'Unable to save the menu item. Please try again.';
    }
}

if($rest_id <= 0){
    $rest_id = (int)($_GET['rest_id'] ?? 0);
}
?>
<h2>Add Menu Item</h2>
<?php if($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Restaurant</label>
        <select name="restaurant_id" class="form-control" required>
            <option value="">Select a restaurant</option>
            <?php while($restaurant = $restaurants->fetch_assoc()): ?>
                <option value="<?php echo $restaurant['id']; ?>" <?php echo $restaurant['id'] == $rest_id ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($restaurant['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
    </div>
    <div class="mb-3">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
    </div>
    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Save Item</button>
    <a href="<?php echo $rest_id ? 'menu_items.php?rest_id=' . $rest_id : 'restaurants.php'; ?>" class="btn btn-secondary">Cancel</a>
</form>
<?php require_once 'admin_footer.php'; ?>