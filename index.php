<?php require_once 'inc/header.php'; ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">🍕 All Restaurants</h1>
        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="add_restaurant.php" class="btn btn-success">+ Add Restaurant</a>
        <?php endif; ?>
    </div>
    <form method="GET" class="mb-5">
        <div class="row g-2 justify-content-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name..." 
                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <select name="cuisine" class="form-select">
                    <option value="">All Cuisines</option>
                    <?php
                    $cuisine_query = "SELECT DISTINCT cuisine FROM restaurants WHERE cuisine IS NOT NULL AND cuisine != ''";
                    $cuisine_result = $conn->query($cuisine_query);
                    $selected_cuisine = $_GET['cuisine'] ?? '';
                    while($cuisine = $cuisine_result->fetch_assoc()):
                    ?>
                        <option value="<?php echo htmlspecialchars($cuisine['cuisine']); ?>" 
                            <?php echo ($selected_cuisine == $cuisine['cuisine']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cuisine['cuisine']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">🔍 Filter</button>
            </div>
        </div>
    </form>

    <div class="row g-4">
        <?php
        $search = $conn->real_escape_string($_GET['search'] ?? '');
        $cuisine = $conn->real_escape_string($_GET['cuisine'] ?? '');
        $sql = "SELECT * FROM restaurants WHERE 1";
        if(!empty($search)) $sql .= " AND name LIKE '%$search%'";
        if(!empty($cuisine)) $sql .= " AND cuisine = '$cuisine'";
        $result = $conn->query($sql);
        
        if($result->num_rows == 0):
            echo '<div class="col-12 text-center"><div class="alert alert-info">No restaurants found.</div></div>';
        endif;
        
        while($row = $result->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <?php
                    $restImage = !empty($row['image']) ? $row['image'] : '';
                    $restImagePath = $restImage ? __DIR__ . '/uploads/menu/' . $restImage : '';
                    if (!$restImage || !file_exists($restImagePath)) {
                        $restImage = '';
                        $normalizedName = strtolower(preg_replace('/[^a-z0-9]/', '', $row['name']));
                        foreach (glob(__DIR__ . '/uploads/menu/*') as $file) {
                            $base = strtolower(preg_replace('/[^a-z0-9]/', '', pathinfo($file, PATHINFO_FILENAME)));
                            if ($base === $normalizedName) {
                                $restImage = basename($file);
                                break;
                            }
                        }
                        $restImagePath = $restImage ? __DIR__ . '/uploads/menu/' . $restImage : '';
                    }
                    $hasImage = $restImage && file_exists($restImagePath);
                ?>
                <?php if($hasImage): ?>
                    <img src="uploads/menu/<?php echo rawurlencode($restImage); ?>" class="image-16-9" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px;">
                        <span class="text-muted">No image available</span>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($row['cuisine']); ?> Cuisine</p>
                    <p class="card-text small">📍 <?php echo htmlspecialchars($row['address']); ?></p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="restaurant.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary w-100">View Menu →</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>