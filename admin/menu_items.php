<?php require_once 'admin_auth.php';
$rest_id = (int)$_GET['rest_id'];
$rest = $conn->query("SELECT * FROM restaurants WHERE id=$rest_id")->fetch_assoc();
if(!$rest) die("Restaurant not found.");
?>
<h2>Menu Items: <?php echo htmlspecialchars($rest['name']); ?> <a href="add_menu_item.php?rest_id=<?php echo $rest_id; ?>" class="btn btn-success float-end">+ Add Item</a></h2>
<table class="table table-bordered mt-3">
    <thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Actions</th></tr></thead>
    <tbody>
    <?php
    $items = $conn->query("SELECT * FROM menu_items WHERE restaurant_id=$rest_id");
    while($item = $items->fetch_assoc()):
    ?>
        <tr>
            <td><?php echo $item['id']; ?></td>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td><?php echo htmlspecialchars($item['description']); ?></td>
            <td>$<?php echo number_format($item['price'],2); ?></td>
            <td>
                <a href="edit_menu_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_menu_item.php?id=<?php echo $item['id']; ?>&rest_id=<?php echo $rest_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<a href="restaurants.php" class="btn btn-secondary">Back to Restaurants</a>
<?php require_once 'admin_footer.php'; ?>