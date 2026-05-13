<?php require_once 'admin_auth.php'; ?>
<?php
$hasImageColumn = $conn->query("SHOW COLUMNS FROM restaurants LIKE 'image'")->num_rows > 0;
if(!$hasImageColumn){
    $conn->query("ALTER TABLE restaurants ADD image VARCHAR(255) DEFAULT 'default-rest.jpg'");
    $hasImageColumn = true;
}
?>
<h2>Add Restaurant</h2>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label>Cuisine</label><input type="text" name="cuisine" class="form-control" required></div>
    <div class="mb-3"><label>Address</label><textarea name="address" class="form-control" required></textarea></div>
    <div class="mb-3"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
    <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
    <button type="submit" name="submit" class="btn btn-primary">Save Restaurant</button>
    <a href="restaurants.php" class="btn btn-secondary">Cancel</a>
</form>
<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $cuisine = $_POST['cuisine'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $image = 'default-rest.jpg';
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
    $stmt = $conn->prepare("INSERT INTO restaurants (name, address, phone, cuisine, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $address, $phone, $cuisine, $image);
    $stmt->execute();
    header("Location: restaurants.php");
    exit();
}
?>
<?php require_once 'admin_footer.php'; ?>