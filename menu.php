<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error: " . mysqli_connect_error());
/* FILTER */
$filter = $_GET['filter'] ?? 'all';
/* ================= DEBUG: Check Table ================= */
// Uncomment the lines below to see what tables exist
// $tables = mysqli_query($conn, "SHOW TABLES");
// echo "<pre>Tables: "; print_r($tables); echo "</pre>";

/* ================= DEBUG: Check Products Table Structure ================= */
// Uncomment to see column names
// $result = mysqli_query($conn, "DESCRIBE products");
// echo "<pre>Columns: "; print_r(mysqli_fetch_all($result)); echo "</pre>";

/* ================= DEBUG: Count Total Products ================= */
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"));
$active = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE is_purchased=0"));
$surplus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE food_type='surplus'"));
$regular = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE food_type='regular'"));

// DEBUG OUTPUT
// echo "<div style='background:#f0f0f0; padding:20px; margin:20px; border-radius:10px;'>";
// echo "<h3>🔍 Debug Info</h3>";
// echo "<p>Total Products in DB: <strong>{$total['total']}</strong></p>";
// echo "<p>Active (is_purchased=0): <strong>{$active['total']}</strong></p>";
// echo "<p>Surplus Items: <strong>{$surplus['total']}</strong></p>";
// echo "<p>Regular Items: <strong>{$regular['total']}</strong></p>";

// // Show first product details to check structure
// $sample = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products LIMIT 1"));
// if($sample) {
//     echo "<p>Sample Product Columns: <strong>" . implode(', ', array_keys($sample)) . "</strong></p>";
// }
// echo "</div>";

/* ================= CART & BUY LOGIC (Same as before) ================= */
if(isset($_GET['add_to_cart'])){
    $pid=intval($_GET['add_to_cart']);
    $_SESSION['cart'][$pid]=($_SESSION['cart'][$pid]??0)+1;
    header("Location: menu.php?filter=".$_GET['filter']."&action=added");exit;
}

if(isset($_GET['buy_id'])){
    $id = intval($_GET['buy_id']);
    $p  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));
    if($p && $p['quantity'] > 0){
        mysqli_query($conn,"UPDATE products SET quantity = quantity - 1, is_purchased = IF(quantity - 1 <= 0, 1, 0) WHERE id = $id");
        $_SESSION['buy_success'] = "🎉 {$p['name']} purchased successfully!";
    } else {
        $_SESSION['buy_error'] = "❌ Sorry, item is out of stock.";
    }
    header("Location: product.php?id=$id&action=bought");exit;
}

/* ================= FILTER LOGIC ================= */
$filter = $_GET['filter'] ?? 'all';
$where = "is_purchased=0 AND (food_type='regular' OR expiry_time>NOW())";

if($filter == 'surplus') {
    $where .= " AND food_type='surplus'";
} elseif($filter == 'regular') {
    $where .= " AND food_type='regular'";
}

$products = mysqli_query($conn, "SELECT * FROM products WHERE $where ORDER BY expiry_time ASC");

if(!$products) {
    echo "<div style='background:red; color:white; padding:20px;'>❌ SQL Error: " . mysqli_error($conn) . "</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Menu - Kuzin</title>

<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">

<style>
body{
    margin:0;
    font-family:Inter, sans-serif;
    background: var(--bg-main);
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:auto;
    padding:30px 20px;
}

/* PAGE HEADER */
.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h2{
    margin:0;
    font-size:28px;
    color:#222;
}

/* GREEN POINT BOX */
.green-box{
    background:#ecfdf5;
    color:#065f46;
    padding:12px 18px;
    border-radius:12px;
    font-weight:600;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

/* FILTER BUTTONS */
.filters{
    display:flex;
    gap:12px;
    margin-bottom:30px;
}

.filter-btn{
    padding:8px 18px;
    border-radius:30px;
    border:1px solid #ddd;
    background:white;
    text-decoration:none;
    font-weight:600;
    color:#333;
    transition:.3s;
}

.filter-btn:hover{
    background:#ff5722;
    color:white;
}

.filter-btn.active{
    background:#ff5722;
    color:white;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
    transition:.3s;
    position:relative;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

.card img{
    width:100%;
    height:190px;
    object-fit:cover;
}

/* CARD BODY */
.card-body{
    padding:18px;
}

.card-body h3{
    margin:0 0 6px;
    font-size:18px;
    color:#222;
}

.price{
    color:#ff5722;
    font-weight:700;
    font-size:18px;
    margin:8px 0;
}

/* BADGE */
.badge{
    position:absolute;
    top:12px;
    left:12px;
    background:#dc2626;
    color:white;
    padding:5px 10px;
    border-radius:8px;
    font-size:12px;
    font-weight:600;
}

/* BUTTONS */
.btns{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.btn{
    flex:1;
    text-align:center;
    padding:9px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-weight:600;
    font-size:14px;
    transition:.3s;
}

.buy{
    background:#ff5722;
}

.buy:hover{
    background:#e64a19;
}

.cart{
    background:#000;
}

.cart:hover{
    background:#333;
}

/* ALERT */
.alert{
    padding:12px 18px;
    border-radius:10px;
    margin-bottom:20px;
    font-weight:600;
    background:#ecfdf5;
    color:#065f46;
    border:1px solid #10b981;
}
</style>
<?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
<?php include 'navbar.php'; ?>

<div class="container">

<?php if(isset($_GET['action'])): ?>
<div class="alert">🛒 Item added to cart successfully!</div>
<?php endif; ?>

<div class="page-header">
    <h2>Available Food (<?= ucfirst($filter) ?>)</h2>

    <?php if(isset($_SESSION['email'])): 
        $u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT green_points FROM users WHERE email='{$_SESSION['email']}'"));
        $greenPoints=$u['green_points']??0;
    ?>
        <div class="green-box">
            🌱 Green Points: <?= $greenPoints ?>
        </div>
    <?php endif; ?>
</div>

<!-- FILTER -->
<div class="filters">
    <a href="menu.php?filter=all" class="filter-btn <?= $filter=='all'?'active':''?>">All</a>
    <a href="menu.php?filter=surplus" class="filter-btn <?= $filter=='surplus'?'active':''?>">Surplus</a>
    <a href="menu.php?filter=regular" class="filter-btn <?= $filter=='regular'?'active':''?>">Regular</a>
</div>

<div class="grid">

<?php if(mysqli_num_rows($products) > 0): ?>
<?php while($p=mysqli_fetch_assoc($products)):
$price=$p['food_type']=='surplus'
?($p['price']*(1-$p['discount_percent']/100))
:$p['price'];
?>

<div class="card">

<?php if($p['food_type']=='surplus'): ?>
<span class="badge"><?=$p['discount_percent']?>% OFF</span>
<?php endif; ?>

<a href="product.php?id=<?=$p['id']?>">
<img src="<?=$p['image']?>">
</a>

<div class="card-body">

<a href="product.php?id=<?=$p['id']?>" style="text-decoration:none;">
<h3><?=$p['name']?></h3>
</a>

<p style="font-size:13px;color:#666">
<?= substr($p['description'],0,80) ?>...
</p>

<p class="price">Rs <?=number_format($price,2)?></p>

<div class="btns">
<a class="btn buy" href="?buy_id=<?=$p['id']?>&filter=<?=$filter?>">Buy Now</a>
<a class="btn cart" href="?add_to_cart=<?=$p['id']?>&filter=<?=$filter?>">Add to Cart</a>
</div>

</div>
</div>

<?php endwhile; ?>
<?php else: ?>
<p>No products available.</p>
<?php endif; ?>

</div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>