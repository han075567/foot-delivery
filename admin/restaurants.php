<?php require_once 'admin_auth.php'; ?>
<h2>Manage Restaurants <a href="add_restaurant.php" class="btn btn-success float-end">+ Add New Restaurant</a></h2>
<table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
        <tr><th>ID</th><th>Name</th><th>Cuisine</th><th>Address</th><th>Phone</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php
    $result = $conn->query("SELECT * FROM restaurants ORDER BY id DESC");
    while($row = $result->fetch_assoc()):
    ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['cuisine']); ?></td>
            <td><?php echo htmlspecialchars($row['address']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td>
                <a href="edit_restaurant.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete_restaurant.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this restaurant and all its menu items?')">Delete</a>
                <a href="menu_items.php?rest_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Menu</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php require_once 'admin_footer.php'; ?>