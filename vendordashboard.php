<?php mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); ?>
<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'vendor') {
    header("Location: loginpage.php");
    exit;
}

$con = new mysqli("localhost","root","","food2save");
if($con->connect_error) die("DB Error");

$email = $_SESSION['email'];
/* ---------- VENDOR INFO ---------- */
$v_result = $con->query("SELECT * FROM vendors WHERE email='$email'");
$v = $v_result ? $v_result->fetch_assoc() : null;

// HELPER FUNCTION - SAFE SINGLE VALUE QUERY
function getSingleValue($con, $query, $default = 0) {
    $result = $con->query($query);
    if (!$result) return $default;
    $row = $result->fetch_assoc();
    return $row ? ($row['c'] ?? $row['r'] ?? $row['green_points'] ?? $row['saved_kg'] ?? $default) : $default;
}

/* ---------- ACTIONS ---------- */
if (isset($_GET['sell_id'])) {
    $pid = intval($_GET['sell_id']);
    $con->query("UPDATE products SET is_purchased=1, sold=1 WHERE id=$pid AND vendor_email='$email'");
    header("Location: vendordashboard.php");
    exit;
}

if (isset($_GET['delete_id'])) {
    $pid = intval($_GET['delete_id']);
    $con->query("DELETE FROM products WHERE id=$pid AND vendor_email='$email'");
    header("Location: vendordashboard.php");
    exit;
}
$vendor_id = $v['id'] ?? 0;

/* ---------- CALCULATE EARNINGS ---------- */
$totalEarnings = getSingleValue($con, "
    SELECT COALESCE(SUM(total_price),0) c 
    FROM orders 
    WHERE vendor_id='$vendor_id' 
    AND status='completed'
");
/* ---------- ORDER STATS ---------- */
$pendingOrders = getSingleValue($con,"
    SELECT COUNT(*) c FROM orders 
    WHERE vendor_id='$vendor_id' AND status='pending'
");

$completedOrders = getSingleValue($con,"
    SELECT COUNT(*) c FROM orders 
    WHERE vendor_id='$vendor_id' AND status='completed'
");
/* ---------- revenue graph ---------- */
$revenueData = $con->query("
    SELECT 
        MONTH(order_date) AS month,
        SUM(total_price) AS revenue
    FROM orders
    WHERE vendor_id='$vendor_id'
    AND status='completed'
    GROUP BY MONTH(order_date)
    ORDER BY month
");
$months = [];
$revenues = [];

if($revenueData){
    while($row = $revenueData->fetch_assoc()){
        $months[] = date("M", mktime(0,0,0,$row['month'],1));
        $revenues[] = (float)$row['revenue'];
    }
}
/* ---------- COMPLETE ORDER ---------- */
/* ---------- COMPLETE ORDER ---------- */
if (isset($_GET['complete_order'])) {
    $order_id = intval($_GET['complete_order']);

    $stmt = $con->prepare("
        UPDATE orders 
        SET status='completed' 
        WHERE id=? AND vendor_id=?
    ");
    $stmt->bind_param("ii", $order_id, $vendor_id);
    $stmt->execute();

    header("Location: vendordashboard.php");
    exit;
}

/* ---------- CANCEL ORDER ---------- */
if (isset($_GET['cancel_order'])) {
    $order_id = intval($_GET['cancel_order']);

    $stmt = $con->prepare("
        UPDATE orders 
        SET status='cancelled', cancellation_reason='Cancelled by vendor'
        WHERE id=? AND vendor_id=?
    ");
    $stmt->bind_param("ii", $order_id, $vendor_id);
    $stmt->execute();

    header("Location: vendordashboard.php");
    exit;
}

/* ---------- STATS ---------- */
$totalProducts = getSingleValue($con, "SELECT COUNT(*) c FROM products WHERE vendor_email='$email'");
$soldProducts = getSingleValue($con, "SELECT COUNT(*) c FROM products WHERE vendor_email='$email' AND is_purchased=1");
$availableProducts = $totalProducts - $soldProducts;
$rating = getSingleValue($con, "SELECT ROUND(AVG(r.rating),1) r FROM reviews r JOIN products p ON r.product_id = p.id WHERE p.vendor_email='$email'");
$green_points = getSingleValue($con, "
    SELECT COALESCE(SUM(o.quantity)*10,0) AS green_points
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE p.vendor_email='$email'
    AND p.food_type='surplus'
");
$kgSaved = floor($green_points / 10);

/* ---------- PRODUCTS ---------- */
$products = $con->query("
    SELECT * FROM products
    WHERE vendor_email='$email'
    ORDER BY expiry_time ASC
");

/* ---------- GREEN POINTS & CO2 SAVED ---------- */
$green = getSingleValue($con, "
    SELECT COALESCE(SUM(o.quantity),0) * 0.5 AS saved_kg
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE p.vendor_email='$email' AND p.food_type='surplus'
");

/* ---------- ORDER HISTORY ---------- */
$orders = $con->prepare("
    SELECT 
        o.id,
        o.order_id,
        o.quantity,
        o.total_price,
        o.status,
        o.cancellation_reason,
        o.order_date,
        p.name AS product_name,
        u.name AS customer_name,
        u.phone AS customer_phone
    FROM orders o
    JOIN products p ON o.product_id = p.id
    JOIN users u ON o.user_id = u.id
    WHERE o.vendor_id = ?
    ORDER BY o.order_date DESC
");

$orders->bind_param("i", $vendor_id);
$orders->execute();
$resultOrders = $orders->get_result();

?>

<!DOCTYPE html>
<html>
<head>
<title>Vendor Dashboard | Kuzin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<?php include 'theme_style.php'; ?>

<style>
*{box-sizing:border-box;font-family:Inter}
body{margin:0; background: var(--bg-main);}

/* Layout */
.dashboard{display:flex;min-height:100vh}

/* Sidebar */
.sidebar{
    width:240px;background:#1f2937;color:#fff;padding:20px;position:fixed;height:100%;
}
.sidebar h2{margin-bottom:30px}
.sidebar a{
    display:block;padding:12px;color:#cbd5e1;text-decoration:none;
    border-radius:8px;margin-bottom:8px
}
.sidebar a.active,.sidebar a:hover{background:#374151;color:#fff}

/* Main */
.main{
    margin-left:240px;padding:25px;width:calc(100% - 240px)
}

/* Header */
.topbar{
    display:flex;justify-content:space-between;align-items:center;margin-bottom:25px
}
.profile{display:flex;align-items:center;gap:10px}
.profile img{width:42px;height:42px;border-radius:50%;object-fit:cover}

/* Welcome */
.welcome{
    background:linear-gradient(135deg,#f97316,#fb923c);
    color:white;border-radius:18px;padding:30px;margin-bottom:30px
}

/* Stats */
.stats{
    display:grid;grid-template-columns:repeat(4,1fr);
    gap:20px;margin-bottom:30px
}
.stat{
    background:white;border-radius:16px;padding:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.06)
}
.stat h3{margin:0;font-size:26px}
.stat p{margin:5px 0 0;color:#555}

/* Products */
.section-title{margin:30px 0 15px;font-size:18px}
.products {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(260px,1fr));
    gap:20px;
}

.card {
    display:flex;
    flex-direction: column;
    justify-content: space-between;
    background: var(--bg-card);
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    overflow: hidden;
    transition: transform 0.2s ease;
}
.card:hover { transform: translateY(-5px); }

.card-image {
    position: relative;
    width:100%;
    height:180px;
    overflow:hidden;
}
.card-image img {
    width:100%;
    height:100%;
    object-fit:cover;
}
.discount-badge {
    position:absolute;
    top:10px; left:10px;
    background:#16a34a;
    color:#fff;
    font-size:13px;
    padding:5px 8px;
    border-radius:12px;
    font-weight:600;
}

.card-content {
    padding:15px;
}
.card-content h4 {
    margin:0 0 8px;
    font-size:16px;
}
.card-content .price {
    font-weight:600;
    color:#f97316;
    margin-bottom:5px;
}
.timer {
    font-size:13px;
    color:#dc2626;
    margin-top:5px;
}

.card-actions {
    display:flex;
    gap:8px;
    padding:10px 15px 15px;
}
.card-actions a {
    flex:1;
    text-align:center;
    padding:8px 0;
    border-radius:8px;
    text-decoration:none;
    font-size:13px;
    color:#fff;
}
.card-actions .sell { background:#16a34a; }
.card-actions .edit { background:#6366f1; }
.card-actions .delete { background:#dc2626; }

@media(max-width:600px){
    .products {
        grid-template-columns: 1fr;
    }
}

/* Orders */
table{
    width:100%;border-collapse:collapse;background:white;
    border-radius:16px;overflow:hidden
}
th,td{padding:12px;text-align:left}
th{background:#f3f4f6}
tr:not(:last-child){border-bottom:1px solid #eee}

/* Empty state */
.empty-state{color:#6b7280;text-align:center;padding:40px}

.status-pending { background:#fef3c7; color:#92400e; }
.status-completed { background:#d1fae5; color:#065f46; }
.status-cancelled { background:#fee2e2; color:#991b1b; }

</style>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">
<?php include 'theme_style.php'; ?>
</head>

<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
<?php include 'navbar.php'; ?>
<!-- Profile Icon Top Right -->
<div style="position:absolute; top:80px; right:30px;">
    <a href="vendor_edit.php">
        <img src="../uploads/vendors/<?= $v['profile_image'] ?? 'default.png' ?>" 
             style="width:55px;height:55px;border-radius:50%;
             object-fit:cover;border:3px solid #f97316;cursor:pointer;">
    </a>
</div>

<div class="dashboard">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Welcome</h2>
    <a class="active">Dashboard</a>
    <a href="add_product.php">Add Product</a>
    <a href="theme.php">Theme</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
    <div><?= date("l, d M Y") ?></div>
    
</div>

<!-- WELCOME -->
<div class="welcome">
    <h1>Hi, <?= htmlspecialchars($v['shop_name'] ?? 'Vendor') ?> 👋</h1>
    <p>Here's what's happening with your store today</p>
</div>

<!-- STATS -->
<div class="stats">
    <div class="stat"><h3><?= $totalProducts ?></h3><p>Total Products</p></div>
    <div class="stat"><h3><?= $soldProducts ?></h3><p>Sold Items</p></div>
    <div class="stat"><h3><?= $availableProducts ?></h3><p>Available</p></div>
    <div class="stat"><h3><?= $rating ?> ★</h3><p>Rating</p></div>
</div>

<!-- GREEN POINTS -->
<div style="display:flex;gap:20px;margin-bottom:30px">
    <div class="stat" style="flex:1">
        🌱 <strong><?= $green_points ?></strong> Green Points earned<br>
        ♻️ Approx <strong><?= $kgSaved ?></strong> meals food waste saved
    </div>
    <div class="stat" style="flex:1;text-align:center">
        <h3><?= round($green,1) ?> kg</h3>
        CO₂ Saved 🌱
    </div>
</div>

<! --REVENUE CHART -- >   
<h3 class="section-title">Monthly Revenue</h3>
<canvas id="revenueChart" height="100"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Revenue (Rs)',
            data: <?= json_encode($revenues) ?>,
            borderColor: '#f97316',
            backgroundColor: 'rgba(249,115,22,0.2)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>
<!-- PRODUCTS -->
<h3 class="section-title">Your Active Products</h3>
<div class="products">
<?php 
$hasProducts = false;
if ($products && $products->num_rows > 0):
    while($p = $products->fetch_assoc()): 
        if($p['is_purchased'] == 0): 
            $hasProducts = true;
?>
<div class="card">
    <div class="card-image">
        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <?php if($p['food_type'] == 'surplus'): ?>
        <div class="discount-badge"><?= $p['discount_percent'] ?>% OFF</div>
        <?php endif; ?>
    </div>
    <div class="card-content">
        <h4><?= htmlspecialchars($p['name']) ?></h4>
        <p class="price">Rs <?= $p['price'] ?></p>
        <?php if($p['food_type'] == 'surplus'): ?>
        <div class="timer" id="timer<?= $p['id'] ?>"></div>
        <script>
        var countDownDate<?= $p['id'] ?> = new Date("<?= $p['expiry_time'] ?>").getTime();
        var x<?= $p['id'] ?> = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate<?= $p['id'] ?> - now;
            if (distance < 0) {
                document.getElementById("timer<?= $p['id'] ?>").innerHTML = "Expired ❌";
                clearInterval(x<?= $p['id'] ?>);
                return;
            }
            var hours = Math.floor((distance % (1000*60*60*24))/(1000*60*60));
            var minutes = Math.floor((distance % (1000*60*60))/(1000*60));
            document.getElementById("timer<?= $p['id'] ?>").innerHTML =
                "⏱ " + hours + "h " + minutes + "m left";
        }, 1000);
        </script>
        <?php endif; ?>
    </div>
    <div class="card-actions">
        <a class="sell" href="?sell_id=<?= $p['id'] ?>">Sold</a>
        <a class="edit" href="edit_product.php?product_id=<?= $p['id'] ?>">Edit</a>
        <a class="delete" href="?delete_id=<?= $p['id'] ?>" onclick="return confirm('Delete product?')">Delete</a>
    </div>
</div>
<?php 
        endif; 
    endwhile; 
endif; 
?>
<?php if (!$hasProducts): ?>
<div class="empty-state">
    No active products. <a href="add_product.php">Add your first product →</a>
</div>
<?php endif; ?>
</div>

<!-- ORDER HISTORY -->
<h3 class="section-title">Order History</h3>

<?php if ($resultOrders && $resultOrders->num_rows > 0): ?>

<table>
<tr>
    <th>Order ID</th>
    <th>Product</th>
    <th>Customer</th>
    <th>Phone</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php while($o = $resultOrders->fetch_assoc()): ?>
<tr>
    <td>#<?= htmlspecialchars($o['order_id']) ?></td>
    <td><?= htmlspecialchars($o['product_name']) ?></td>
    <td><?= htmlspecialchars($o['customer_name']) ?></td>
    <td><?= htmlspecialchars($o['customer_phone']) ?></td>
    <td><?= (int)$o['quantity'] ?></td>
    <td>Rs <?= number_format($o['total_price'],2) ?></td>
    <td><?= date('d M Y', strtotime($o['order_date'])) ?></td>
    <td>

<?php
$status = strtolower($o['status']);

if($status === 'completed'){
    echo "<span style='color:#16a34a;font-weight:600'>Completed ✔</span>";
}
elseif($status === 'pending'){
    echo "<span style='color:#f59e0b;font-weight:600'>Pending ⏳</span>";
    echo "<br><a href='?complete_order=".$o['id']."' style='color:#16a34a;font-size:12px'>Mark Completed</a>";
    echo " | ";
    echo "<a href='?cancel_order=".$o['id']."' style='color:#dc2626;font-size:12px'>Cancel</a>";
}
elseif($status === 'cancelled'){
    echo "<span style='color:#dc2626;font-weight:600'>Cancelled ❌</span>";
    if(!empty($o['cancellation_reason'])){
        echo "<br><small>Reason: ".htmlspecialchars($o['cancellation_reason'])."</small>";
    }
}
?>

    </td>
</tr>
<?php endwhile; ?>

</table>

<?php else: ?>
<div class="empty-state">No orders yet.</div>
<?php endif; ?>
