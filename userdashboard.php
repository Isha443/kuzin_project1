<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: loginpage.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("Database connection failed: " . mysqli_connect_error());

// Fetch user info safely
$email = $_SESSION['email'];
$user_q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($user_q);
if(!$user){
    die("User not found!");
}

// Order stats
$order_count_q = mysqli_query($conn,"SELECT COUNT(*) as total FROM orders WHERE user_id='{$user['id']}'");
$order_count = $order_count_q ? mysqli_fetch_assoc($order_count_q)['total'] : 0;

$total_spent_q = mysqli_query($conn,"SELECT SUM(total_price) as total FROM orders WHERE user_id='{$user['id']}'");
$total_spent = $total_spent_q ? (mysqli_fetch_assoc($total_spent_q)['total'] ?? 0) : 0;

// Purchased products
$purchased = mysqli_query($conn,"
    SELECT p.name, p.image, o.quantity, o.total_price, o.order_date
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.user_id='{$user['id']}' AND o.status='completed'
    ORDER BY o.order_date DESC
");

// Wishlist (using your table structure)
$wishlist = mysqli_query($conn,"
    SELECT p.id, p.name, p.price, p.image
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    WHERE w.user_email='{$user['email']}'
");

// Cart (assuming you have a cart table: cart_id, user_email, product_id, quantity)
$cart = mysqli_query($conn,"
    SELECT p.id, p.name, p.price, p.image, c.quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_email='{$user['email']}'
");
?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buyer Dashboard | Kuzin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --primary:#ff5722;
    --bg-main:#f9fafb;
    --bg-card:#fff;
    --text:#111827;
    --text-muted:#6b7280;
}
body{
    margin:0;
    font-family:Inter;
    background:var(--bg-main);
}
.container{
    max-width:1200px;
    margin:auto;
    padding:30px;
}
h1,h2,h3,h4{margin:0}
.card{
    background:var(--bg-card);
    border-radius:15px;
    padding:20px;
    box-shadow:0 6px 20px rgba(0,0,0,.08);
    margin-bottom:25px;
}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}
.stat h2{
    font-size:2.5rem;
    color:var(--primary);
}
.stat p{
    margin-top:5px;
    color:var(--text-muted);
}
.btn{
    display:inline-block;
    padding:8px 16px;
    background:var(--primary);
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    margin-top:10px;
    font-size:14px;
}
.section-title{
    margin-bottom:15px;
    font-size:20px;
    color:var(--text);
}
.products-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}
.product-card{
    background:var(--bg-card);
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 6px 15px rgba(0,0,0,.05);
    transition:transform .2s;
}
.product-card:hover{transform:translateY(-5px);}
.product-card img{
    width:100%;
    height:150px;
    object-fit:cover;
}
.product-info{
    padding:10px 15px;
}
.product-info h4{
    font-size:16px;
    margin-bottom:5px;
}
.product-info p{
    color:var(--primary);
    font-weight:600;
}
.product-actions{
    display:flex;
    justify-content:space-between;
    padding:10px 15px 15px;
}
.product-actions a{
    text-decoration:none;
    font-size:13px;
    padding:6px 8px;
    border-radius:8px;
    color:#fff;
}
.add-cart{background:#16a34a;}
.remove-wish{background:#dc2626;}
</style>
<link rel="stylesheet" href="navbar.css">
<?php include 'theme_style.php';?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
<?php include 'navbar.php'; ?>

<div class="container">

    <!-- Welcome -->
     <h1>Welcome, <?= htmlspecialchars($user['name'] ?? 'User') ?> 👋</h1>
<p>Email: <?= htmlspecialchars($user['email'] ?? '-') ?></p>



    <!-- Stats -->
    <div class="grid">
        <div class="card stat">
            <h2><?=$order_count?></h2>
            <p>Total Orders</p>
            <a href="orders.php" class="btn">View Orders</a>
        </div>
        <div class="card stat">
            <h2>Rs <?=number_format($total_spent,2)?></h2>
            <p>Total Spent</p>
        </div>
        <div class="card stat">
            <h2>⚙</h2>
            <p>Account Settings</p>
            <a href="userprofile.php" class="btn">Manage Profile</a>
        </div>
    </div>

    <!-- Purchased Products -->
    <h3 class="section-title">Purchased Products</h3>
    <?php if($purchased->num_rows>0): ?>
    <div class="products-grid">
        <?php while($p = $purchased->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?=htmlspecialchars($p['image'])?>" alt="<?=htmlspecialchars($p['name'])?>">
            <div class="product-info">
                <h4><?=htmlspecialchars($p['name'])?></h4>
                <p>Rs <?=number_format($p['total_price'],2)?></p>
                <small>Qty: <?=$p['quantity']?> | <?=date('d M Y', strtotime($p['order_date']))?></small>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <p>No purchased products yet.</p>
    <?php endif; ?>

    <!-- Wishlist -->
    <h3 class="section-title">Wishlist</h3>
    <?php if($wishlist->num_rows>0): ?>
    <div class="products-grid">
        <?php while($w = $wishlist->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?=htmlspecialchars($w['image'])?>" alt="<?=htmlspecialchars($w['name'])?>">
            <div class="product-info">
                <h4><?=htmlspecialchars($w['name'])?></h4>
                <p>Rs <?=number_format($w['price'],2)?></p>
            </div>
            <div class="product-actions">
                <a href="addtocart.php?id=<?=$w['id']?>" class="add-cart">Add to Cart</a>
                <a href="removewishlist.php?id=<?=$w['id']?>" class="remove-wish">Remove</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <p>Your wishlist is empty.</p>
    <?php endif; ?>

    <!-- Cart Items -->
    <h3 class="section-title">Cart</h3>
    <?php if($cart->num_rows>0): ?>
    <div class="products-grid">
        <?php while($c = $cart->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?=htmlspecialchars($c['image'])?>" alt="<?=htmlspecialchars($c['name'])?>">
            <div class="product-info">
                <h4><?=htmlspecialchars($c['name'])?></h4>
                <p>Rs <?=number_format($c['price'],2)?></p>
                <small>Qty: <?=$c['quantity']?></small>
            </div>
            <div class="product-actions">
                <a href="checkout.php?id=<?=$c['id']?>" class="add-cart">Checkout</a>
                <a href="removecart.php?id=<?=$c['id']?>" class="remove-wish">Remove</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <p>Your cart is empty.</p>
    <?php endif; ?> 

</div>
</body>
</html>