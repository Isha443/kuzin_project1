
<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");
date_default_timezone_set('Asia/Kathmandu');

$id = intval($_GET['id'] ?? 0);
$product = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));

if(!$product){
    header("Location: homepage.php");
    exit;
}

$isExpired = ($product['food_type'] == 'surplus' 
              && strtotime($product['expiry_time']) <= time());

$isSoldOut = ($product['quantity'] <= 0 || $product['is_purchased'] == 1);

// Calculate price
$price = $product['food_type'] == 'surplus' ? ($product['price'] * (1 - $product['discount_percent'] / 100)) : $product['price'];

// Handle Add to Cart (Save to Database)
if(isset($_GET['add_to_cart']) && isset($_SESSION['email'])){
    $pid = intval($_GET['add_to_cart']);
    $qty = intval($_GET['quantity'] ?? 1);
    
    // Check if already in cart
    mysqli_query($conn,"
INSERT INTO cart (user_email, product_id, quantity, added_at)
VALUES ('{$_SESSION['email']}', $pid, $qty, NOW())
ON DUPLICATE KEY UPDATE quantity = quantity + $qty
");
    
    // Redirect to cart page
    header("Location: cart.php?action=added"); exit;
}

// Handle Add to Wishlist
if(isset($_GET['add_wishlist']) && isset($_SESSION['email'])){
    $pid = intval($_GET['add_wishlist']);
    mysqli_query($conn, "INSERT IGNORE INTO wishlist (user_email, product_id) VALUES ('{$_SESSION['email']}', $pid)");
    header("Location: product.php?id=$id&action=wished"); exit;
}
// Get user id
$userEmail = $_SESSION['email'];
$userQuery = mysqli_query($conn,"SELECT id FROM users WHERE email='$userEmail'");
$userData = mysqli_fetch_assoc($userQuery);
$user_id = $userData['id'];

// Handle Buy Now (Direct Purchase)
if(isset($_GET['buy_now']) && isset($_SESSION['email'])){

    $pid = intval($_GET['buy_now']);
    $qty = intval($_GET['quantity'] ?? 1);

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$pid"));

    if($p && $p['quantity'] >= $qty && $p['quantity'] > 0){

    $vendor_id = $p['vendor_id'];

        $total = $price * $qty;
        $order_id = uniqid("ORD");

        // Deduct stock
        mysqli_query($conn,"
        UPDATE products 
        SET quantity = quantity - $qty 
        WHERE id = $pid
        ");

        // Insert order
       $sql = "INSERT INTO orders 
(order_id, user_id, product_id, vendor_id, quantity, price, total_price, status, order_date)
VALUES
('$order_id',$user_id,$pid,$vendor_id,$qty,$price,$total,'Placed',NOW())";

$result = mysqli_query($conn,$sql);

if(!$result){
    die("SQL Error: ".mysqli_error($conn));
}
        
        // Green points for surplus
        if($p['food_type'] == 'surplus'){
            $points = 10 * $qty;
            mysqli_query($conn,"UPDATE users SET green_points = green_points + $points WHERE email='{$_SESSION['email']}'");
        }
        
        $_SESSION['buy_success'] = "🎉 Successfully purchased {$qty} x {$p['name']}!";
    } else {
        $_SESSION['buy_error'] = "❌ Sorry, insufficient stock.";
    }
    
    header("Location: product.php?id=$id&action=bought"); exit;
}

// Handle Review Submission
if(isset($_POST['submit_review']) && isset($_SESSION['email'])){
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    mysqli_query($conn, "INSERT INTO reviews (product_id, user_email, rating, comment, review_date) VALUES ($id, '{$_SESSION['email']}', $rating, '$comment', NOW())");
    header("Location: product.php?id=$id&action=reviewed"); exit;
}

// Check if in wishlist
$in_wishlist = false;
if(isset($_SESSION['email'])){
    $wish = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_email='{$_SESSION['email']}' AND product_id=$id");
    $in_wishlist = mysqli_num_rows($wish) > 0;
}

// Get Vendor Info
$vendor_id = $product['vendor_id'];
$vendor_email = $product['vendor_email'];   
$vendor_name = explode('@', $vendor_email)[0];
$vendor_products = mysqli_query($conn, "SELECT * FROM products WHERE vendor_id='$vendor_id' AND id != $id AND is_purchased=0 AND (food_type='regular' OR expiry_time>NOW()) LIMIT 6");

// Get Random Products
$random_products = mysqli_query($conn,"
    SELECT * FROM products 
    WHERE id != $id 
    AND vendor_id != '$vendor_id'
    AND is_purchased=0 
    AND (food_type='regular' OR expiry_time>NOW())
    ORDER BY RAND() 
    LIMIT 6
");

// Get Recommendations
$recommend = mysqli_query($conn,"
    SELECT * FROM products
    WHERE (category='{$product['category']}' OR food_type='{$product['food_type']}')
    AND id != $id
    AND is_purchased=0
    AND (food_type='regular' OR expiry_time>NOW())
    ORDER BY expiry_time ASC
    LIMIT 4
");

// Get Reviews
$reviews = mysqli_query($conn,"SELECT * FROM reviews WHERE product_id=$id ORDER BY review_date DESC");

// Action messages
$action_message = '';
$popup_script = '';
if(isset($_GET['action'])){
    
    if($_GET['action'] == 'bought' && isset($_SESSION['buy_success'])){
        $action_message = '<div class="alert success">'.$_SESSION['buy_success'].'</div>';
        unset($_SESSION['buy_success']);
    } elseif($_GET['action'] == 'bought' && isset($_SESSION['buy_error'])){
        $action_message = '<div class="alert error">'.$_SESSION['buy_error'].'</div>';
        unset($_SESSION['buy_error']);
    } elseif($_GET['action'] == 'wished'){
        $action_message = '<div class="alert success">❤️ Added to wishlist!</div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title><?=$product['name']?> - Kuzin</title>
<style>
body{margin:0;font-family:Inter; background: var(--bg-main);}
.container{max-width:1200px;margin:auto;padding:20px}
.product{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-bottom:40px}
.img{position:relative}
.img img{width:100%;height:400px;object-fit:cover;border-radius:16px}
.wishlist-btn{position:absolute;top:15px;right:15px;background:white;width:45px;height:45px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;cursor:pointer;box-shadow:0 4px 15px rgba(0,0,0,.15);text-decoration:none}
.wishlist-btn.active{color:#dc2626}
.details h1{margin:0;font-size:28px}
.details p{margin:10px 0}
.price{color:#ff5722;font-size:24px;font-weight:700}
.original-price{text-decoration:line-through;color:#999;font-size:16px}
.badge{background:#dc2626;color:white;font-size:12px;padding:4px 8px;border-radius:6px;margin:10px 0}
.timer{color:#dc2626;font-weight:600;font-size:14px}

/* Quantity Selector */
.quantity-selector{display:flex;align-items:center;gap:15px;margin:20px 0}
.qty-btn{width:40px;height:40px;border:2px solid #ff5722;background:white;color:#ff5722;font-size:20px;border-radius:8px;cursor:pointer;transition:0.2s;font-weight:bold}
.qty-btn:hover{background:#ff5722;color:white}
.qty-input{width:60px;height:40px;text-align:center;font-size:18px;border:2px solid #ddd;border-radius:8px;font-weight:600}
.total-price{margin:15px 0;font-size:20px;font-weight:600;color:#333}
.total-price span{color:#ff5722;font-size:24px}

.btns{display:flex;gap:10px;margin-top:20px}
.btns a,.btns button{flex:1;text-align:center;padding:12px;border-radius:8px;text-decoration:none;color:white;font-size:16px;font-weight:600;cursor:pointer;border:none}
.buy{background:#ff5722}
.cart{background:#000}
.wishlist{background:#dc2626}

.vendor-section{background:white;border-radius:16px;padding:20px;margin-bottom:20px;box-shadow:0 8px 30px rgba(0,0,0,.08)}
.vendor-link{display:flex;align-items:center;gap:15px;text-decoration:none;color:inherit;cursor:pointer}
.vendor-avatar{width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#ff5722,#ff8a65);display:flex;align-items:center;justify-content:center;color:white;font-size:24px;font-weight:bold}
.vendor-info h3{margin:0 0 5px 0}
.vendor-info p{margin:0;color:#666;font-size:14px}
.vendor-stats{margin-top:10px;display:flex;gap:20px}
.vendor-stats span{font-size:13px;color:#666}

.recommend-section,.random-section{margin-bottom:40px}
.recommend-section h2,.random-section h2{margin-bottom:20px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px}
.card{ background: var(--bg-card);;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.08);overflow:hidden;transition:0.3s}
.card:hover{transform:translateY(-5px)}
.card img{width:100%;height:170px;object-fit:cover}
.card-body{padding:15px}
.card-body h4{margin:0 0 10px 0}
.card{ position:relative; }
.reviews-section{background:white;border-radius:16px;padding:20px;margin-bottom:20px;box-shadow:0 8px 30px rgba(0,0,0,.08)}
.reviews-section h2{margin-top:0}
.review{margin-bottom:20px;border-bottom:1px solid #eee;padding-bottom:15px}
.review:last-child{border-bottom:none}
.review .user{font-weight:600}
.review .rating{color:#ff5722}
.review .date{color:#555;font-size:12px}
.review-form{margin-top:20px}
.review-form textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;margin:10px 0}
.alert{padding:12px;border-radius:10px;margin-bottom:20px;font-weight:600}
.alert.success{background:#ecfdf5;color:#065f46;border:1px solid #10b981}
.alert.error{background:#fef2f2;color:#991b1b;border:1px solid #ef4444}

@media(max-width:768px){.product{grid-template-columns:1fr}.grid{grid-template-columns:1fr 1fr}}
</style>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">
<script>
let unitPrice = <?= $price ?>;
let maxStock = <?= $product['quantity'] ?>;

function changeQty(val){
    let qtyInput = document.getElementById("qty");
    let qty = parseInt(qtyInput.value) || 1;

    qty += val;

    if(qty < 1) qty = 1;
    if(qty > maxStock) qty = maxStock;

    qtyInput.value = qty;
    updateTotal();
}

function updateTotal(){
    let qtyInput = document.getElementById("qty");
    let qty = parseInt(qtyInput.value) || 1;

    if(qty < 1) qty = 1;
    if(qty > maxStock) qty = maxStock;

    qtyInput.value = qty;

    document.getElementById("totalPrice").innerText =
        "Rs " + (unitPrice * qty).toFixed(2);
}
</script>
<?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">

<?php include 'navbar.php'; ?>
<div class="container">
<?=$action_message?>
<?=$popup_script ?? ''?>
<div class="product">
<div class="img">
<img src="<?=$product['image']?>">
<?php if($isSoldOut): ?>
<div style="
position:absolute;
top:15px;
left:15px;
background:#000;
color:white;
padding:8px 14px;
border-radius:8px;
font-weight:bold;
z-index:10;">
SOLD OUT
</div>
<?php endif; ?>
<?php if(isset($_SESSION['email'])): ?>
<a href="?id=<?=$id?>&add_wishlist=<?=$id?>" class="wishlist-btn <?=$in_wishlist?'active':''?>"><?=$in_wishlist?'❤️':'🤍'?></a>
<?php endif; ?>
</div>

<div class="details">
<h1><?=$product['name']?></h1>
<p><?=$product['description']?></p>

<?php if($product['food_type']=='surplus'): ?>
<span class="badge"><?=$product['discount_percent']?>% OFF</span>
<p class="original-price">Rs <?=number_format($product['price'],2)?></p>
<p class="timer" data-exp="<?=strtotime($product['expiry_time'])?>"></p>
<?php endif; ?>
<?php if($isExpired): ?>
<p style="color:#dc2626;font-weight:bold;">⛔ This surplus item has expired</p>
<?php endif; ?>
<p><strong>Category:</strong> <?=$product['category']?></p>
<p><strong>Food Type:</strong> <?=$product['food_type']?></p>
<p><strong>Available Quantity:</strong> <span id="stock"><?=$product['quantity']?></span></p>

<?php if(isset($_SESSION['email'])): ?>

<?php if(!$isSoldOut && !$isExpired): ?>

<!-- Quantity Selector -->
<div class="quantity-selector">
<label><strong>Quantity:</strong></label>
<button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
<input type="number" class="qty-input" id="qty" value="1" 
min="1" max="<?=$product['quantity']?>" onchange="updateTotal()">
<button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
</div>

<div class="total-price">
Total: <span id="totalPrice">Rs <?=number_format($price,2)?></span>
</div>

<div class="btns">
<button type="button" class="buy"
onclick="window.location.href='purchases.php?id=<?=$id?>&buy_now=<?=$id?>&quantity='+document.getElementById('qty').value">
Buy Now
</button>

<button type="button" class="cart"
onclick="window.location.href='cart.php?add=<?=$id?>&quantity='+document.getElementById('qty').value">
Add to Cart
</button>
</div>

<?php else: ?>

<div style="margin-top:20px;padding:15px;background:#fef2f2;color:#991b1b;border-radius:10px;font-weight:bold;">
<?= $isExpired ? "⛔ This item has expired" : "❌ This product is sold out" ?>
</div>

<?php endif; ?>

<?php else: ?>
<p><a href="login.php" style="color:#ff5722;font-weight:bold;">Login</a> to buy or add to cart</p>
<?php endif; ?>
<!-- Quantity Selector -->
<?php if(isset($_SESSION['email'])): ?>

    <?php if(!$isSoldOut && !$isExpired): ?>
        <!-- Quantity + Buttons -->
    <?php else: ?>
        <!-- Sold out / Expired message -->
    <?php endif; ?>

<?php else: ?>
<p><a href="login.php">Login</a> to buy or add to cart</p>
<?php endif; ?>
</div>
</div>

<!-- Vendor Section -->
<div class="vendor-section">
<a href="vendor.php?email=<?=urlencode($vendor_email)?>" class="vendor-link">
<div class="vendor-avatar"><?=strtoupper($vendor_name[0])?></div>
<div class="vendor-info">
<h3><?=$vendor_name?>'s Shop</h3>
<p><?=$vendor_email?></p>
<div class="vendor-stats">
<span>🏪 View Shop</span>
<span>📦 <?=mysqli_num_rows($vendor_products)?> Products</span>
</div>
</div>
</a>
</div>

<!-- Vendor's Other Products -->
<?php if(mysqli_num_rows($vendor_products) > 0): ?>
<div class="vendor-section">
<h3>More from <?=$vendor_name?></h3>
<div class="grid">
<?php while($vp = mysqli_fetch_assoc($vendor_products)): ?>
<div class="card">
<a href="product.php?id=<?=$vp['id']?>"><img src="<?=$vp['image']?>"></a>
<div class="card-body">
<h4><?=$vp['name']?></h4>
<p class="price">Rs <?=number_format($vp['food_type']=='surplus'?($vp['price']*(1-$vp['discount_percent']/100)):$vp['price'],2)?></p>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
<?php endif; ?>

<!-- Random Products -->
<?php if(mysqli_num_rows($random_products) > 0): ?>
<div class="random-section">
<h2>You Might Also Like</h2>
<div class="grid">
<?php while($r = mysqli_fetch_assoc($random_products)): ?>
<div class="card">
<a href="product.php?id=<?=$r['id']?>"><img src="<?=$r['image']?>"></a>
<div class="card-body">
<h4><?=$r['name']?></h4>
<p class="price">Rs <?=number_format($r['food_type']=='surplus'?($r['price']*(1-$r['discount_percent']/100)):$r['price'],2)?></p>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
<?php endif; ?>

<!-- Recommendations -->
<?php if($recommend && mysqli_num_rows($recommend)>0): ?>
<div class="recommend-section">
<h2>Recommended for You</h2>
<div class="grid">
<?php while($r=mysqli_fetch_assoc($recommend)): ?>
<div class="card">
<a href="product.php?id=<?=$r['id']?>"><img src="<?=$r['image']?>"></a>
<div class="card-body">
<h4><?=$r['name']?></h4>
<p class="price">Rs <?=number_format($r['food_type']=='surplus'?($r['price']*(1-$r['discount_percent']/100)):$r['price'],2)?></p>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
<?php endif; ?>

<!-- Reviews -->
<div class="reviews-section">
<h2>Customer Reviews</h2>
<?php if(mysqli_num_rows($reviews)>0): ?>
<?php while($rev=mysqli_fetch_assoc($reviews)): ?>
<div class="review">
<div class="user">
<?=explode('@', $rev['user_email'])[0]?></div>
<div class="rating">⭐ <?=str_repeat('⭐', $rev['rating']-1)?></div>
<div class="date"><?=date('M d, Y', strtotime($rev['review_date']))
?></div>
<p><?=$rev['comment']?></p>
</div>
<?php endwhile; ?>
<?php else: ?>
<p>No reviews yet. Be the first to review this product!</p>
<?php endif; ?>
<?php if(isset($_SESSION['email'])): ?>
<div class="review-form">
<h3>Write a Review</h3>
<form method="POST" action="product.php?id=<?=$id?>">
<label for="rating">Rating:</label>
<select name="rating" id="rating" required>
<option value="">Select</option>
<option value="5">5 - Excellent</option>
<option value="4">4 - Good</option>
<option value="3">3 - Average</option>
<option value="2">2 - Poor</option>
<option value="1">1 - Terrible</option>
</select>
<label for="comment">Comment:</label>
<textarea name="comment" id="comment" rows="4" required></textarea>
<button type="submit" name="submit_review" class="btn buy">Submit Review</button>
</form>
<?php else: ?>
<p><a href="login.php" style="color:#ff5722;font-weight:bold;">Login</a> to write a review</p>
<?php endif; ?><script>
function startTimers(){
    document.querySelectorAll("[data-exp]").forEach(el=>{
        let exp = parseInt(el.dataset.exp) * 1000;

        function update(){
            let now = new Date().getTime();
            let diff = exp - now;

            if(diff <= 0){
                el.innerHTML = "⛔ Expired";
                return;
            }

            let h = Math.floor(diff / (1000*60*60));
            let m = Math.floor((diff % (1000*60*60))/(1000*60));
            let s = Math.floor((diff % (1000*60))/1000);

            el.innerHTML = "⏳ Expires in: " + h+"h "+m+"m "+s+"s";
        }

        update();
        setInterval(update,1000);
    });
}
startTimers();
</script>
</div>

