<?php require_once 'admin_auth.php'; ?>

<?php
$total_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$total_users = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$total_restaurants = $conn->query("SELECT COUNT(*) as c FROM restaurants")->fetch_assoc()['c'];
$pending_orders = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='pending'")->fetch_assoc()['c'];

$monthly_sales = $conn->query("
    SELECT DATE_FORMAT(order_date, '%Y-%m') as month, SUM(total_amount) as total 
    FROM orders 
    WHERE status='delivered' 
    GROUP BY month 
    ORDER BY month DESC 
    LIMIT 6
");
$months = [];
$totals = [];
while($row = $monthly_sales->fetch_assoc()){
    array_unshift($months, $row['month']);
    array_unshift($totals, $row['total']);
}
?>

<h1 class="mb-4">Admin Dashboard</h1>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Orders</h5>
                <p class="card-text display-4"><?php echo $total_orders; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Registered Users</h5>
                <p class="card-text display-4"><?php echo $total_users; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Restaurants</h5>
                <p class="card-text display-4"><?php echo $total_restaurants; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Pending Orders</h5>
                <p class="card-text display-4"><?php echo $pending_orders; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        Monthly Sales (Last 6 Months) – Delivered Orders
    </div>
    <div class="card-body">
        <canvas id="salesChart" height="100"></canvas>
    </div>
</div>

<div class="list-group">
    <a href="restaurants.php" class="list-group-item list-group-item-action">🍕 Manage Restaurants & Menu</a>
    <a href="orders.php" class="list-group-item list-group-item-action">📦 Manage Orders</a>
    <a href="../index.php" class="list-group-item list-group-item-action">🏠 View Website</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
            label: 'Sales Amount ($)',
            data: <?php echo json_encode($totals); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Dollars ($)' }
            },
            x: {
                title: { display: true, text: 'Month' }
            }
        }
    }
});
</script>

<?php require_once 'admin_footer.php'; ?>