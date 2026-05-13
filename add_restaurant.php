<?php require_once 'inc/header.php';
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin'){
    header('Location: index.php');
    exit();
}

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $cuisine = trim($_POST['cuisine'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $image = 'default-rest.jpg';

    if($name === '' || $cuisine === '' || $address === ''){
        $error = 'Please fill in name, cuisine, and address.';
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

        $stmt = $conn->prepare("INSERT INTO restaurants (name, address, phone, cuisine, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $address, $phone, $cuisine, $image);
        if($stmt->execute()){
            header('Location: index.php');
            exit();
        }
        $error = 'Unable to save the restaurant. Please try again.';
    }
}
?>
<div class="container mt-4">
    <h2>Add Restaurant</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"></div>
        <div class="mb-3"><label>Cuisine</label><input type="text" name="cuisine" class="form-control" required value="<?php echo htmlspecialchars($_POST['cuisine'] ?? ''); ?>"></div>
        <div class="mb-3"><label>Address</label><textarea name="address" class="form-control" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea></div>
        <div class="mb-3"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"></div>
        <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
        <button type="submit" class="btn btn-primary">Save Restaurant</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require_once 'inc/footer.php'; ?>