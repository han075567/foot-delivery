<?php require_once 'inc/header.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header('Location: index.php');
    exit();
}

$rest_id = (int)($_GET['rest_id'] ?? 0);
$restaurant = $conn->query("SELECT name FROM restaurants WHERE id=$rest_id")->fetch_assoc();
if(!$restaurant) die("Restaurant not found.");

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $image = 'default-item.jpg';

    if($name === ''){
        $error = 'Please enter a name for the menu item.';
    } elseif($price <= 0){
        $error = 'Please enter a valid price.';
    } else {
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
            $target_dir = 'uploads/menu/';
            if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $original_name = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $safe_name = preg_replace('/[^A-Za-z0-9_-]/', '_', $original_name);
            $image_name = time() . '_' . $safe_name . ($extension ? '.' . $extension : '');
            $target_file = $target_dir . $image_name;
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
                $image = $image_name;
            }
        }

        $stmt = $conn->prepare("INSERT INTO menu_items (restaurant_id, name, description, price, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issds", $rest_id, $name, $desc, $price, $image);
        if($stmt->execute()){
            header("Location: restaurant.php?id=$rest_id");
            exit();
        }
        $error = 'Unable to save the menu item. Please try again.';
    }
}
?>
<div class="container mt-4">
    <h2>Add Menu Item to <?php echo htmlspecialchars($restaurant['name']); ?></h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
        </div>
        <div class="mb-3">
            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save Item</button>
        <a href="restaurant.php?id=<?php echo $rest_id; ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once 'inc/footer.php'; ?>