<?php require_once 'inc/header.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
$order_id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];
$order = $conn->query("SELECT * FROM orders WHERE id=$order_id AND user_id=$user_id")->fetch_assoc();
if(!$order) die("Order not found.");
?>
<h2>Track Order #<?php echo $order_id; ?></h2>
<div class="card">
    <div class="card-body">
        <p><strong>Current Status:</strong> 
            <span id="order_status" class="badge bg-<?php 
                echo $order['status']=='delivered'?'success':($order['status']=='preparing'?'primary':'warning'); 
            ?>"><?php echo ucfirst($order['status']); ?></span>
        </p>
        <div class="progress mb-3">
            <div id="status_progress" class="progress-bar" role="progressbar" style="width: 0%;">0%</div>
        </div>
        <p><strong>Last Updated:</strong> <span id="last_update">Just now</span></p>
        <button id="refresh_status" class="btn btn-secondary btn-sm">Refresh Status</button>
    </div>
</div>

<script>
const orderDate = <?php echo json_encode($order['order_date']); ?>;
const refreshButton = document.getElementById('refresh_status');

function getBadgeClass(status) {
    if(status === 'delivered') return 'success';
    if(status === 'preparing') return 'primary';
    if(status === 'cancelled') return 'danger';
    return 'warning';
}

function getDisplayStatus(status) {
    if(status === 'delivered') return 'Complete';
    return status.charAt(0).toUpperCase() + status.slice(1);
}

function computeProgress(status, orderDate) {
    if(status === 'cancelled') return 0;
    if(status === 'delivered') return 100;

    const start = new Date(orderDate).getTime();
    const now = Date.now();
    const elapsedSeconds = Math.max(0, Math.floor((now - start) / 1000));
    const percent = Math.min(100, Math.round((elapsedSeconds / 1800) * 100));
    return percent;
}

function applyProgress(status, orderDate) {
    const statusSpan = document.getElementById('order_status');
    const progressBar = document.getElementById('status_progress');
    const percent = computeProgress(status, orderDate);
    const displayStatus = (percent === 100 && status !== 'cancelled') ? 'delivered' : status;
    const badgeClass = getBadgeClass(displayStatus);

    statusSpan.innerHTML = getDisplayStatus(displayStatus);
    statusSpan.className = 'badge bg-' + badgeClass;
    progressBar.style.width = percent + '%';
    progressBar.innerHTML = percent + '%';
}

function updateStatus() {
    fetch('ajax_order_status.php?id=<?php echo $order_id; ?>')
        .then(response => response.json())
        .then(data => {
            applyProgress(data.status, data.order_date);
            document.getElementById('last_update').innerHTML = new Date().toLocaleTimeString();
        })
        .catch(err => console.log(err));
}

applyProgress('<?php echo $order['status']; ?>', orderDate);
updateStatus();
setInterval(updateStatus, 5000); // Auto-refresh every 5 seconds
refreshButton.addEventListener('click', updateStatus);
</script>
<a href="my_orders.php" class="btn btn-secondary">Back to Orders</a>
<?php require_once 'inc/footer.php'; ?>