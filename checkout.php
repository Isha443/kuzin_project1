<?php
session_start();
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<h2>Your cart is empty!</h2>";
    exit;
}

if(isset($_POST['checkout'])){
    // redirect to payment page
    header("Location: payment.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { background:#000; color:#fff; font-family:Arial; }
        .btn { background:orange; color:#000; padding:10px 20px; border:none; cursor:pointer; }
        .btn:hover { background:#fff; color:#000; }
    </style>
</head>
<body>
    <h2>Checkout</h2>
    <form method="post">
        <button type="submit" name="checkout" class="btn">Proceed to Payment</button>
    </form>
</body>
</html>
