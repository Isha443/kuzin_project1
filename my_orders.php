<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!isset($_SESSION['user_id'])){
    header("Location: loginpage.php");
    exit;
}
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<style>
body{
    background:#f1f3f6;
    font-family:'Segoe UI';
}
.container{
    max-width:1000px;
    margin:30px auto;
}
.order{
    background:#fff;
    padding:15px;
    margin-bottom:15px;
    border-radius:8px;
}
.order h4{
    margin:0 0 5px;
}
.small{
    font-size:14px;
    color:#555;
}
</style>
</head>

<body>

<div class="container">
<h2>My Orders</h2>

<?php
$q = mysqli_query($conn,"
    SELECT * FROM `order`
    WHERE user_id='$user_id'
    ORDER BY order_date DESC
");

while($o = mysqli_fetch_assoc($q)){
?>
<div class="order">
    <h4><?= $o['product_name']; ?></h4>
    <p class="small">
        Price: Rs <?= $o['price']; ?> |
        Qty: <?= $o['quantity']; ?> |
        Total: Rs <?= $o['total']; ?><br>
        Ordered on: <?= date("d M Y, h:i A", strtotime($o['order_date'])); ?>
    </p>
</div>
<?php } ?>

</div>

</body>
</html>
