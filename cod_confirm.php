<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");
if(!isset($_SESSION['email'])){
    header("Location: loginpage.php");
    exit;
}

// Fetch cart items for this user
$cart_items = mysqli_query($conn,"
    SELECT 
c.product_id,
c.quantity AS cart_qty,
p.id,
p.vendor_id,
p.name,
p.price,
p.food_type,
p.discount_percent,
p.image,
p.category
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_email = '{$_SESSION['email']}'
");

$total_order = 0;
$cart_array = [];
while($item = mysqli_fetch_assoc($cart_items)){

    $qty = $item['cart_qty']; // user selected quantity

    $price = ($item['food_type'] === 'surplus')
        ? $item['price'] * (1 - $item['discount_percent']/100)
        : $item['price'];

    $subtotal = $price * $qty;

    $total_order += $subtotal;

    $item['quantity'] = $qty;
    $item['price'] = $price;
    $item['subtotal'] = $subtotal;

    $cart_array[] = $item;
}
//     $total_order += $subtotal;
//     $item['price'] = $price;
//     $item['subtotal'] = $subtotal;
//     $cart_array[] = $item;
// }

// Handle COD confirmation
if(isset($_POST['confirm_cod'])){

    $user_email = $_SESSION['email'];

    // Get user id
    $user_res = mysqli_query($conn,"SELECT id FROM users WHERE email='$user_email'");
    $user_row = mysqli_fetch_assoc($user_res);
    $user_id = $user_row['id'];

    // Generate ONE order code for all items
    $order_code = 'ORD'.time().rand(100,999);

    foreach($cart_array as $item){

        $vendor_id = $item['vendor_id'];
        $product_id = $item['product_id'];
        $qty = $item['quantity']; 
        $price = $item['price'];
        $total = $item['subtotal'];

        // Insert into orders table
        mysqli_query($conn,"
            INSERT INTO orders
            (order_id,user_id,product_id,vendor_id,quantity,price,total_price,status,order_date)
            VALUES
            ('$order_code',$user_id,$product_id,$vendor_id,$qty,$price,$total,'pending',NOW())
        ");

        // Insert into order_items table
        mysqli_query($conn,"
            INSERT INTO order_items
            (order_id,product_id,vendor_id,quantity,price,total_price,created_at)
            VALUES
            ('$order_code',$product_id,$vendor_id,$qty,$price,$total,NOW())
        ");
    }

    // Clear cart
    mysqli_query($conn,"DELETE FROM cart WHERE user_email='$user_email'");

    $_SESSION['order_success']="Order placed successfully!";
    header("Location: cart.php");
    exit;
}?>

<!DOCTYPE html>
<html>
<head>
<title>Confirm COD | Food2Save</title>
<style>
body{
    margin:0;
    font-family:'Segoe UI', Arial;
    background: var(--bg-main, #f7f7f7);
}

.container{
    max-width:900px;
    margin:40px auto;
    display:flex;
    flex-direction:column;
    gap:25px;
}

.cart-item, .summary-box{
    background:#fff;
    border-radius:8px;
    padding:20px;
}

.cart-item{
    display:grid;
    grid-template-columns:80px 1fr 120px;
    gap:15px;
    align-items:center;
    border-top:1px solid #eee;
}

.cart-item:first-child{ border-top:none; }

.cart-item img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:6px;
}

.item-details h4{
    margin:0;
    font-size:16px;
}

.item-details p{
    margin:4px 0;
    font-size:14px;
    color:#555;
}

.summary-box h3{
    margin-top:0;
    border-bottom:1px solid #eee;
    padding-bottom:10px;
}

.row{
    display:flex;
    justify-content:space-between;
    margin:10px 0;
    font-size:14px;
}

.total{
    font-size:18px;
    font-weight:700;
}

.pay-btn{
    width:100%;
    margin-top:15px;
    padding:14px;
    background:#ff5722;
    border:none;
    color:white;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
}

.pay-btn:hover{
    background:#e64a19;
}

.back-link{
    display:inline-block;
    margin-top:10px;
    text-decoration:none;
    color:#ff5722;
    font-weight:600;
}

.back-link:hover{
    text-decoration:underline;
}

@media(max-width:600px){
    .cart-item{
        grid-template-columns:70px 1fr 100px;
    }
}
</style>
<link rel="stylesheet" href="navbar.css">
<?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
<?php include 'navbar.php'; ?>
<div class="container">

    <h2>Confirm Your Cash on Delivery Order</h2>

    <?php foreach($cart_array as $item): ?>
    <div class="cart-item">
        <img src="<?=$item['image']?>">
        <div class="item-details">
            <h4><?=$item['name']?></h4>
            <p>Category: <?=$item['category']?></p>
            <p>Price: Rs <?=number_format($item['price'],2)?></p>
            <p>Qty: <?=$item['quantity']?></p>
        </div>
        <div class="item-details">
            <h4>Rs <?=number_format($item['subtotal'],2)?></h4>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="summary-box">
        <h3>Order Summary</h3>
        <div class="row">
            <span>Items Total</span>
            <span>Rs <?=number_format($total_order,2)?></span>
        </div>
        <div class="row">
            <span>Delivery</span>
            <span>Free</span>
        </div>
        <div class="row total">
            <span>Grand Total</span>
            <span>Rs <?=number_format($total_order,2)?></span>
        </div>

        <form method="post">
            <button type="submit" name="confirm_cod" class="pay-btn">Confirm Purchase</button>
        </form>

        <a href="cart.php" class="back-link">← Back to Cart</a>
    </div>

</div>

</body>
</html>