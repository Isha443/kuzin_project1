<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "food2save");
if (!$conn) die("DB Error");

// ---------------- SESSION CART ----------------
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ---------------- USER SETTINGS ----------------
$userPreferredCategory = $_SESSION['preferred_category'] ?? '';
$selectedCategory = $_GET['category'] ?? '';
$success_msg = "";

// ---------------- ADD TO CART ----------------
if (isset($_GET['add_cart'])) {
    $id = intval($_GET['add_cart']);

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT quantity FROM products WHERE id=$id"));

    if ($p && $p['quantity'] > 0) {

        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = 1;
        } elseif ($_SESSION['cart'][$id] < $p['quantity']) {
            $_SESSION['cart'][$id]++;
        }

        $success_msg = "🛒 Item added to cart!";
    }
}

// ---------------- BUY NOW ----------------
if (isset($_GET['buy_id'])) {
    $id = intval($_GET['buy_id']);

    $q = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    if ($p = mysqli_fetch_assoc($q)) {

        if ($p['quantity'] > 0) {

            // reduce stock
            mysqli_query($conn,"UPDATE products SET quantity = quantity - 1 WHERE id=$id");

            // hide only if stock finished
            mysqli_query($conn,
                "UPDATE products SET is_purchased = IF(quantity-1<=0,1,0) WHERE id=$id"
            );

            // save order (important)
            mysqli_query($conn,
                "INSERT INTO orders(user_id,product_id,product_name,price,quantity,total)
                 VALUES (1,$id,'{$p['name']}',{$p['price']},1,{$p['price']})"
            );

            // notify vendor
            mysqli_query($conn,
                "INSERT INTO notifications (vendor_email, message)
                 VALUES ('{$p['vendor_email']}', 'Your product {$p['name']} was purchased')"
            );

            $_SESSION['preferred_category'] = $p['category'];
            $userPreferredCategory = $p['category'];

            $success_msg = "✅ Purchase successful!";
        }
    }
}

// ---------------- PRODUCTS ----------------
$where = "WHERE is_purchased=0 AND expiry_time > NOW()";
if ($selectedCategory != '') {
    $where .= " AND category='$selectedCategory'";
}

$products = mysqli_query($conn,
    "SELECT *, TIMESTAMPDIFF(MINUTE, NOW(), expiry_time) AS minutes_left
     FROM products $where ORDER BY expiry_time ASC"
);

// ---------------- RECOMMENDATION ----------------
$recommend = null;
if ($userPreferredCategory != '') {
    $recommend = mysqli_query($conn,
        "SELECT *, TIMESTAMPDIFF(MINUTE, NOW(), expiry_time) AS minutes_left
         FROM products
         WHERE is_purchased=0
         AND category='$userPreferredCategory'
         AND expiry_time > NOW()
         ORDER BY expiry_time ASC
         LIMIT 4"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Food2Save | Home</title>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">

<style>
body{font-family:Arial;background:#f5f5f5;margin:0}
.container{padding:20px}
.top-bar{display:flex;justify-content:space-between;align-items:center}

.category-bar{text-align:center;margin:20px 0}
.category-bar a{margin:5px;padding:8px 15px;background:#eee;color:#333;text-decoration:none;border-radius:20px}
.category-bar a.active{background:#ff5722;color:#fff}

.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:20px}
.card{background:#fff;padding:15px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,.1)}
.card img{width:100%;height:160px;object-fit:cover;border-radius:8px}
.price{color:#ff5722;font-weight:bold}
.timer{color:red;font-size:14px}

.btns{display:flex;gap:8px;margin-top:10px}
button{flex:1;background:#ff5722;color:#fff;border:none;padding:8px;border-radius:5px;cursor:pointer}
.cart-btn{background:#333}

.success{background:#d4edda;color:#155724;padding:12px;border-radius:6px;margin-bottom:15px;text-align:center}
.section-title{margin:30px 0 15px}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">

<div class="top-bar">
<h2>🍽 Food Menu</h2>
<a href="cart.php">🛒 Cart (<?= array_sum($_SESSION['cart']) ?>)</a>
</div>

<?php if($success_msg): ?>
<div class="success"><?= $success_msg ?></div>
<?php endif; ?>

<!-- CATEGORY FILTER -->
<div class="category-bar">
<a href="homepage.php" class="<?= $selectedCategory==''?'active':'' ?>">All</a>
<?php
$cats = mysqli_query($conn,"SELECT DISTINCT category FROM products");
while($c=mysqli_fetch_assoc($cats)){
    $cat=$c['category'];
    echo "<a href='?category=$cat' class='".($selectedCategory==$cat?'active':'')."'>$cat</a>";
}
?>
</div>

<!-- PRODUCTS -->
<div class="grid">
<?php while($p=mysqli_fetch_assoc($products)): ?>
<div class="card">
<img src="<?= $p['image'] ?>">
<h3><?= $p['name'] ?></h3>
<p class="price">Rs <?= $p['price'] ?></p>
<p>Qty: <?= $p['quantity'] ?></p>
<p class="timer">⏱ <?= $p['minutes_left'] ?> min left</p>

<div class="btns">
<button onclick="location.href='?buy_id=<?= $p['id'] ?>'">Buy Now</button>
<button class="cart-btn" onclick="location.href='?add_cart=<?= $p['id'] ?>'">Add to Cart</button>
</div>
</div>
<?php endwhile; ?>
</div>

<!-- RECOMMENDATION -->
<?php if($recommend): ?>
<h2 class="section-title">⭐ Recommended for You</h2>
<div class="grid">
<?php while($r=mysqli_fetch_assoc($recommend)): ?>
<div class="card">
<img src="<?= $r['image'] ?>">
<h3><?= $r['name'] ?></h3>
<p class="price">Rs <?= $r['price'] ?></p>
<p class="timer">⏱ <?= $r['minutes_left'] ?> min left</p>
<button onclick="location.href='?buy_id=<?= $r['id'] ?>'">Buy Now</button>
</div>
<?php endwhile; ?>
</div>
<?php endif; ?>

</div>

<?php include 'footer.php'; ?>
</body>
</html>
