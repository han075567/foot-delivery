<?php require_once 'inc/header.php';
$rest_id = (int)($_GET['id'] ?? 0);
$page = (int)($_GET['page'] ?? 1);
$items_per_page = 6;
$offset = ($page - 1) * $items_per_page;

$restaurant = $conn->query("SELECT * FROM restaurants WHERE id=$rest_id")->fetch_assoc();
if(!$restaurant) die("Restaurant not found.");

$total_items = $conn->query("SELECT COUNT(*) as total FROM menu_items WHERE restaurant_id=$rest_id")->fetch_assoc()['total'];
$total_pages = ceil($total_items / $items_per_page);
$items = $conn->query("SELECT * FROM menu_items WHERE restaurant_id=$rest_id LIMIT $offset, $items_per_page");

$avg = $conn->query("SELECT AVG(rating) as avg_rating FROM restaurant_reviews WHERE restaurant_id=$rest_id")->fetch_assoc()['avg_rating'];
$avg_rating = round($avg, 1);
?>

<div class="container mt-4">
    <?php
        $restaurantImage = !empty($restaurant['image']) ? $restaurant['image'] : '';
        $restaurantImagePath = $restaurantImage ? __DIR__ . '/uploads/menu/' . $restaurantImage : '';
        if (!$restaurantImage || !file_exists($restaurantImagePath)) {
            $restaurantImage = '';
            $normalizedName = strtolower(preg_replace('/[^a-z0-9]/', '', $restaurant['name']));
            foreach (glob(__DIR__ . '/uploads/menu/*') as $file) {
                $base = strtolower(preg_replace('/[^a-z0-9]/', '', pathinfo($file, PATHINFO_FILENAME)));
                if ($base === $normalizedName) {
                    $restaurantImage = basename($file);
                    break;
                }
            }
            $restaurantImagePath = $restaurantImage ? __DIR__ . '/uploads/menu/' . $restaurantImage : '';
        }
        $restaurantHasImage = $restaurantImage && file_exists($restaurantImagePath);
    ?>
    <?php if($restaurantHasImage): ?>
        <img src="uploads/menu/<?php echo rawurlencode($restaurantImage); ?>" class="image-16-9 mb-4" alt="<?php echo htmlspecialchars($restaurant['name']); ?>">
    <?php else: ?>
        <div class="bg-light rounded mb-4 d-flex align-items-center justify-content-center" style="height:360px; width:100%;">
            <span class="text-muted">No restaurant image available</span>
        </div>
    <?php endif; ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="mb-2"><?php echo htmlspecialchars($restaurant['name']); ?></h1>
            <p class="text-muted mb-1">
                <?php echo htmlspecialchars($restaurant['cuisine']); ?> Cuisine • 
                📍 <?php echo htmlspecialchars($restaurant['address']); ?> • 
                📞 <?php echo htmlspecialchars($restaurant['phone']); ?>
            </p>
            <div>⭐ <strong><?php echo $avg_rating ?: 'No reviews'; ?></strong> / 5</div>
        </div>
        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="add_menu_item.php?rest_id=<?php echo $rest_id; ?>" class="btn btn-success btn-lg">+ Add Item</a>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php if($items->num_rows == 0): ?>
            <div class="col-12"><div class="alert alert-warning">No menu items yet.</div></div>
        <?php endif; ?>
        <?php while($item = $items->fetch_assoc()): ?>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <?php
            $itemImage = !empty($item['image']) ? $item['image'] : '';
            $itemImagePath = $itemImage ? __DIR__ . '/uploads/menu/' . $itemImage : '';
            if (!$itemImage || !file_exists($itemImagePath)) {
                $itemImage = '';
                $normalizedItem = strtolower(preg_replace('/[^a-z0-9]/', '', $item['name']));
                foreach (glob(__DIR__ . '/uploads/menu/*') as $file) {
                    $base = strtolower(preg_replace('/[^a-z0-9]/', '', pathinfo($file, PATHINFO_FILENAME)));
                    if ($base === $normalizedItem) {
                        $itemImage = basename($file);
                        break;
                    }
                }
                $itemImagePath = $itemImage ? __DIR__ . '/uploads/menu/' . $itemImage : '';
            }
            $hasItemImage = $itemImage && file_exists($itemImagePath);
        ?>
        <?php if($hasItemImage): ?>
                    <img src="uploads/menu/<?php echo rawurlencode($itemImage); ?>" class="image-16-9" alt="<?php echo htmlspecialchars($item['name']); ?>">
        <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 text-primary mb-0">$<?php echo number_format($item['price'],2); ?></span>
                        <div class="d-flex align-items-center gap-2">
                            <!-- Quantity controls -->
                            <div class="input-group input-group-sm" style="width: 110px;">
                                <button class="btn btn-outline-secondary btn-minus" type="button">−</button>
                                <input type="number" id="qty_<?php echo $item['id']; ?>" value="1" min="1" class="form-control text-center" style="width: 40px;">
                                <button class="btn btn-outline-secondary btn-plus" type="button">+</button>
                            </div>
                            <button class="btn btn-primary btn-sm btn-add-to-cart" data-id="<?php echo $item['id']; ?>">Add</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php if($total_pages > 1): ?>
    <nav class="mt-5">
        <ul class="pagination justify-content-center">
            <?php if($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?id=<?php echo $rest_id; ?>&page=<?php echo $page-1; ?>">← Previous</a></li>
            <?php endif; ?>
            <?php for($i=1; $i<=$total_pages; $i++): ?>
                <li class="page-item <?php echo ($i==$page) ? 'active' : ''; ?>">
                    <a class="page-link" href="?id=<?php echo $rest_id; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
            <?php if($page < $total_pages): ?>
                <li class="page-item"><a class="page-link" href="?id=<?php echo $rest_id; ?>&page=<?php echo $page+1; ?>">Next →</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.btn-minus').forEach(btn => {
    btn.addEventListener('click', function() {
        let input = this.closest('.input-group').querySelector('input');
        let val = parseInt(input.value);
        if(val > 1) input.value = val - 1;
    });
});
document.querySelectorAll('.btn-plus').forEach(btn => {
    btn.addEventListener('click', function() {
        let input = this.closest('.input-group').querySelector('input');
        let val = parseInt(input.value);
        input.value = val + 1;
    });
});

document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', function() {
        const itemId = this.dataset.id;
        const quantityInput = document.querySelector('#qty_' + itemId);
        const quantity = quantityInput ? quantityInput.value : 1;
        
        fetch('ajax_add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'item_id=' + itemId + '&quantity=' + quantity
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Update cart count in navbar
                const cartSpan = document.querySelector('.cart-count');
                if(cartSpan) cartSpan.textContent = data.cart_count;
            } else {
                alert(data.message || 'Error adding to cart');
            }
        })
        .catch(err => {
            console.error('Fetch error:', err);
            alert('Could not connect to server. Make sure ajax_add_to_cart.php exists.');
        });
    });
});
</script>
<?php require_once 'inc/footer.php'; ?>