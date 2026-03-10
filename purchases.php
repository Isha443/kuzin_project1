<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}
if(isset($_POST['confirm_buy'])){

    $pid = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$pid"));

    if($p && $p['quantity'] >= $qty){

        $price = ($p['food_type']=='surplus')
            ? ($p['price']*(1-$p['discount_percent']/100))
            : $p['price'];

        $total = $price * $qty;
        $order_id = uniqid("ORD");

        // reduce stock
        mysqli_query($conn,"UPDATE products SET quantity = quantity - $qty WHERE id=$pid");

        // insert order PROPERLY
        mysqli_query($conn,"
            INSERT INTO orders
            (user_id, product_id, product_name, price, quantity, total, order_date, vendor_id, status, order_id, total_price)
            VALUES
            (
                '{$_SESSION['email']}',
                $pid,
                '{$p['name']}',
                $price,
                $qty,
                $total,
                NOW(),
                '{$p['vendor_email']}',
                'pending',
                '$order_id',
                $total
            )
        ");

        echo "<script>alert('Purchase Successful 🎉'); window.location='cart.php';</script>";
        exit;

    } else {
        echo "<script>alert('Insufficient stock');</script>";
    }
}

$id = intval($_GET['id']);
$qty = intval($_GET['quantity'] ?? 1);

$product = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));

if(!$product){
    header("Location: homepage.php");
    exit;
}

$price = $product['food_type']=='surplus'
    ? ($product['price']*(1-$product['discount_percent']/100))
    : $product['price'];

$total = $price * $qty;
?>
<!DOCTYPE html>
<html>
<head>
<title>Confirm Purchase</title>
<style>
body{font-family:Inter;background:#f8f8f8;margin:0}
.container{max-width:600px;margin:40px auto;background:white;padding:30px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.1)}
img{width:100%;height:250px;object-fit:cover;border-radius:12px}
h2{margin-top:20px}
.price{color:#ff5722;font-size:20px;font-weight:bold}
.total{font-size:22px;margin:20px 0;font-weight:bold}
.btn{display:block;text-align:center;background:#ff5722;color:white;padding:14px;border-radius:10px;text-decoration:none;font-weight:600}
</style>
</head>
<body>
<div class="container">
<img src="<?=$product['image']?>">
<h2><?=$product['name']?></h2>
<p><?=$product['description']?></p>

<p class="price">Price: Rs <?=number_format($price,2)?></p>
<p>Quantity: <?=$qty?></p>
<p class="total">Total: Rs <?=number_format($total,2)?></p>

<form method="post">
    <input type="hidden" name="product_id" value="<?=$id?>">
    <input type="hidden" name="quantity" value="<?=$qty?>">
    <button type="submit" name="confirm_buy" class="btn">
        Confirm Purchase
    </button>
</form>
</div>
</body>
</html>