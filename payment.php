<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
$qty = intval($_GET['quantity'] ?? $_POST['quantity'] ?? 1);

$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
if(!$product){
    header("Location: homepage.php");
    exit;
}

// Calculate price with discount
$price = ($product['food_type'] == 'surplus')
    ? $product['price'] * (1 - $product['discount_percent'] / 100)
    : $product['price'];
$total = $price * $qty;

// If form is submitted (user confirms payment)
if(isset($_POST['confirm_payment'])){
    // Check stock
    if($product['quantity'] < $qty){
        $_SESSION['error'] = "Insufficient stock!";
        header("Location: payment.php?id=$id&quantity=$qty");
        exit;
    }

    // Insert order
    $order_id = uniqid("ORD");
    mysqli_query($conn, "
        INSERT INTO orders 
        (user_id, product_id, product_name, price, quantity, total, order_date, vendor_id, status, order_id, total_price)
        VALUES
        ('{$_SESSION['email']}', 
         $id,
         '{$product['name']}',
         $price,
         $qty,
         $total,
         NOW(),
         '{$product['vendor_email']}',
         'pending',
         '$order_id',
         $total)
    ");

    // Deduct stock
    mysqli_query($conn, "UPDATE products SET quantity = quantity - $qty WHERE id=$id");

    // Green points for surplus
    if($product['food_type'] == 'surplus'){
        $points = 10 * $qty;
        mysqli_query($conn, "UPDATE users SET green_points = green_points + $points WHERE email='{$_SESSION['email']}'");
    }

    $_SESSION['success'] = "Order placed successfully!";
    header("Location: product.php?id=$id");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <style>
        body{font-family:Inter; background:#f8f8f8; margin:0}
        .container{max-width:500px; margin:50px auto; background:white; padding:30px; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,.1)}
        h2{color:#333}
        .product-img{width:100%; height:200px; object-fit:cover; border-radius:12px}
        .total{font-size:20px; font-weight:bold; margin:20px 0}
        button{background:#ff5722; color:white; border:none; padding:12px 20px; border-radius:8px; cursor:pointer; font-size:16px}
        .error{color:#dc2626; background:#fee2e2; padding:10px; border-radius:6px}
        .success{color:#065f46; background:#d1fae5; padding:10px; border-radius:6px}
    </style>
</head>
<body>
<div class="container">
    <h2>Complete Payment</h2>
    <img class="product-img" src="<?=$product['image']?>" alt="">
    <h3><?=$product['name']?></h3>
    <p>Quantity: <?=$qty?></p>
    <p class="total">Total: Rs <?=number_format($total,2)?></p>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="error"><?=$_SESSION['error']?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?=$id?>">
        <input type="hidden" name="quantity" value="<?=$qty?>">
        <button type="submit" name="confirm_payment">Confirm Payment</button>
    </form>
</div>
</body>
</html>