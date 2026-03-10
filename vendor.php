<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");

$email = mysqli_real_escape_string($conn,$_GET['email'] ?? '');

if(!$email){
    header("Location: homepage.php");
    exit;
}

/* Vendor Info */
$vendor = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM vendors WHERE email='$email'")
);

if(!$vendor){
    echo "Vendor not found";
    exit;
}

/* Vendor Products */
$products = mysqli_query($conn,"
    SELECT * FROM products
    WHERE vendor_email='$email'
    AND is_purchased=0
    ORDER BY created_at DESC
");

/* Vendor Rating */
$rating = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT ROUND(AVG(r.rating),1) as avg_rating
    FROM reviews r
    JOIN products p ON r.product_id = p.id
    WHERE p.vendor_email='$email'
"))['avg_rating'] ?? 0;

/* Vendor Reviews */
$reviews = mysqli_query($conn,"
    SELECT r.*, p.name as product_name
    FROM reviews r
    JOIN products p ON r.product_id = p.id
    WHERE p.vendor_email='$email'
    ORDER BY r.review_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title><?=htmlspecialchars($vendor['shop_name'])?> | Kuzin</title>
<style>
body{margin:0;font-family:Inter;background:var(--bg-main)}
.container{max-width:1200px;margin:auto;padding:30px}
.shop-header{
    background:white;
    padding:30px;
    border-radius:16px;
    box-shadow:0 8px 30px rgba(0,0,0,.08);
    margin-bottom:30px
}
.products{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:20px
}
.card{
    background:var(--card-bg);
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}
.card img{width:100%;height:170px;object-fit:cover}
.card-body{padding:15px}
.price{color:#ff5722;font-weight:bold}
.review{background:white;padding:15px;margin-bottom:15px;border-radius:10px}
</style>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">
<?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
<?php include 'navbar.php'; ?>
<div class="container">

<div class="shop-header">
<h1><?=htmlspecialchars($vendor['shop_name'])?></h1>
<p>Email: <?=htmlspecialchars($vendor['email'])?></p>
<p>⭐ Rating: <?= $rating ?></p>
</div>

<h2>Products</h2>
<div class="products">
<?php while($p=mysqli_fetch_assoc($products)): ?>
<div class="card">
<a href="product.php?id=<?=$p['id']?>">
<img src="<?=$p['image']?>">
</a>
<div class="card-body">
<h4><?=htmlspecialchars($p['name'])?></h4>
<p class="price">Rs <?=number_format($p['price'],2)?></p>
</div>
</div>
<?php endwhile; ?>
</div>

<h2 style="margin-top:40px">Customer Reviews</h2>

<?php if(mysqli_num_rows($reviews)>0): ?>
<?php while($r=mysqli_fetch_assoc($reviews)): ?>
<div class="review">
<strong><?=explode('@',$r['user_email'])[0]?></strong>
(<?=htmlspecialchars($r['product_name'])?>)
<br>
⭐ <?=str_repeat("⭐",$r['rating'])?>
<br>
<?=$r['comment']?>
<br>
<small><?=date("d M Y",strtotime($r['review_date']))?></small>
</div>
<?php endwhile; ?>
<?php else: ?>
<p>No reviews yet.</p>
<?php endif; ?>

</div>
<?php include 'footer.php'; ?>
</body>
</html>