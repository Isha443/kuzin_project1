<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    die("Cart empty");
}

$total = 0;
foreach($_SESSION['cart'] as $id => $qty){
    $q = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
    if($p = mysqli_fetch_assoc($q)){
        $price = ($p['food_type']=='surplus')
            ? $p['price'] * (1 - $p['discount_percent']/100)
            : $p['price'];
        $total += $price * $qty;
    }
}

$order_id = "KUZIN_" . time();
$_SESSION['order_id'] = $order_id;
?>

<!DOCTYPE html>
<html>
<head><title>Redirecting to eSewa...</title></head>
<body>

<h3>Redirecting to eSewa…</h3>

<form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form
 " method="POST" id="esewaForm">
 <!-- https://rc.esewa.com.np/api/epay/transaction/status/?product_code=EPAYTEST&total_amount=100&transaction_uuid=123 -->
    <input type="hidden" name="amt" value="<?= $total ?>">
    <input type="hidden" name="txAmt" value="0">
    <input type="hidden" name="psc" value="0">
    <input type="hidden" name="pdc" value="0">
    <input type="hidden" name="tAmt" value="<?= $total ?>">
    <input type="hidden" name="pid" value="<?= $order_id ?>">
    <input type="hidden" name="scd" value="EPAYTEST">

    <!-- ⚠️ CHANGE PATH IF NEEDED -->
   <input type="hidden" name="su"
 value="http://localhost/projectkuzin/Kuzin/index/esewa_success.php">

<input type="hidden" name="fu"
 value="http://localhost/projectkuzin/Kuzin/index/esewa_failed.php">

</form>

<script>
document.getElementById("esewaForm").submit();
</script>

</body>
</html>
