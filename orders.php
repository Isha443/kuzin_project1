<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: loginpage.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","food2save");

$email = $_SESSION['email'];
$user_q = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($user_q);

if(!$user){
    die("User not found");
}

// Fetch orders with product info
$orders = mysqli_query($conn,"
    SELECT o.*, p.name AS product_name, p.price AS product_price
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.user_id='{$user['id']}'
    ORDER BY o.order_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<style>
body{font-family:Inter;background:#f9fafb}
.container{max-width:1100px;margin:auto;padding:40px}
.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
    margin-bottom:15px;
}
.status{
    padding:4px 10px;
    border-radius:6px;
    font-size:12px;
    color:white;
}
.pending{background:#ff9800}
.completed{background:#4caf50}
.cancelled{background:#e53935}
</style>
<?php include 'theme_style.php'; ?>
</head>
 <body class="<?= $_SESSION['theme'] ?? 'light' ?>">

<div class="container">
<h1>My Orders</h1>
<?php if($orders && mysqli_num_rows($orders) > 0): ?>
    <?php while($o = mysqli_fetch_assoc($orders)): ?>
    <div class="card">
        <h3><?= htmlspecialchars($o['product_name']) ?></h3>
        <p>Quantity: <?= (int)$o['quantity'] ?></p>
        <p>Total: Rs <?= number_format($o['total_price'],2) ?></p>
        <p>Date: <?= date("d M Y", strtotime($o['order_date'])) ?></p>
        <span class="status <?= strtolower($o['status']) ?>">
            <?= ucfirst($o['status']) ?>
        </span>
    </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No orders yet.</p>
<?php endif; ?>
</div>
</body>
</html>