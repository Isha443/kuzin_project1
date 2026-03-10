<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");

/* ================= SEARCH & FILTER ================= */
$search = mysqli_real_escape_string($conn,$_GET['search'] ?? '');
$filter = $_GET['filter'] ?? 'all';

/* ================= PRODUCTS ================= */
$where = "is_purchased=0 AND (food_type='regular' OR expiry_time>NOW())";

if($filter == "surplus"){
    $where .= " AND food_type='surplus'";
}
if($filter == "regular"){
    $where .= " AND food_type='regular'";
}
if($search != ''){
    $where .= " AND name LIKE '%$search%'";
}

$products = mysqli_query($conn,"
SELECT * FROM products
WHERE $where
ORDER BY created_at DESC
");

/* ================= TOP PRODUCTS (7 DAYS) ================= */
$topFoods = mysqli_query($conn,"
SELECT p.id,p.name,p.image,SUM(o.quantity) total
FROM orders o
JOIN products p ON o.product_id=p.id
WHERE o.order_date >= DATE_SUB(NOW(),INTERVAL 7 DAY)
GROUP BY o.product_id
ORDER BY total DESC
LIMIT 5
");

/* ================= TOP VENDORS (7 DAYS) ================= */
$topVendors = mysqli_query($conn,"
SELECT p.vendor_email,SUM(o.quantity) total
FROM orders o
JOIN products p ON o.product_id=p.id
WHERE o.order_date >= DATE_SUB(NOW(),INTERVAL 7 DAY)
GROUP BY p.vendor_email
ORDER BY total DESC
LIMIT 4
");

/* ================= GREEN POINTS ================= */
$greenPoints = 0;
if(isset($_SESSION['email'])){
    $u = mysqli_fetch_assoc(mysqli_query($conn,"SELECT green_points FROM users WHERE email='{$_SESSION['email']}'"));
    $greenPoints = $u['green_points'] ?? 0;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Kuzin</title>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">
<style>

body{
    margin:0;
    font-family:Inter;
    background: var(--bg-main);
}

.container{
    max-width:1300px;
    margin:auto;
    padding:30px 20px;
}

.page{
    display:grid;
    grid-template-columns:3fr 1fr;
    gap:30px;
}

/* HEADER AREA */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.search-box{
    display:flex;
    gap:0;
}

.search-box input{
    padding:10px 15px;
    width:250px;
    border-radius:30px 0 0 30px;
    border:1px solid #ddd;
}

.search-box button{
    padding:10px 18px;
    border:none;
    background:#ff5722;
    color:white;
    border-radius:0 30px 30px 0;
    cursor:pointer;
}

.filters{
    display:flex;
    gap:10px;
}

.filters a{
    padding:8px 18px;
    border-radius:30px;
    border:1px solid #ddd;
    text-decoration:none;
    font-weight:600;
    color: var(--filter-text);
    transition:.3s;
}

.filters a.active,
.filters a:hover{
    background:#ff5722;
    color: var(--filter-active-text);
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:25px;
}

/* CARD */
.card{
     background: var(--btn-cart); /* dark gray */
    color: var(--btn-text);       /* white text */
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.price{
    color:#ff5722;
    font-weight:700;
    font-size:18px;
}

.btns{
    display:flex;
    gap:10px;
    margin-top:10px;
}

.btn{
    flex:1;
    padding:8px;
    text-align:center;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    color:white;
}

.buy{background:#ff5722;}
.cart{background:black;}

.badge{
    position:absolute;
    background:#dc2626;
    color:white;
    padding:4px 8px;
    border-radius:8px;
    font-size:12px;
    margin:10px;
}

/* SIDEBAR */
.sidebar{
    position:sticky;
    top:90px;
}

.side-box{
    background:white;
    border-radius:15px;
    padding:15px;
    margin-bottom:20px;
    box-shadow:0 6px 20px rgba(0,0,0,.08);
}

.small-card{
    display:flex;
    gap:10px;
    margin-bottom:10px;
    align-items:center;
}
.card { position:relative; }
.small-card img{
    width:55px;
    height:55px;
    border-radius:8px;
    object-fit:cover;
}

.green-box{
    background:#ecfdf5;
    color:#065f46;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    font-weight:600;
}

</style>
<?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">

<?php include 'navbar.php'; ?>

<div class="container">

<?php if(isset($_SESSION['email'])): ?>
<div class="green-box">
🌱 Green Points: <?= $greenPoints ?>
</div>
<?php endif; ?>

<div class="top-bar">

<div class="filters">
<a href="?filter=all" class="<?= $filter=='all'?'active':'' ?>">All</a>
<a href="?filter=surplus" class="<?= $filter=='surplus'?'active':'' ?>">Surplus</a>
<a href="?filter=regular" class="<?= $filter=='regular'?'active':'' ?>">Regular</a>
</div>

<form method="GET" class="search-box">
<input type="text" name="search" placeholder="Search food..." value="<?= htmlspecialchars($search) ?>">
<button>Search</button>
</form>

</div>

<div class="page">

<!-- LEFT PRODUCTS -->
<div>
<div class="grid">
<?php if($products && mysqli_num_rows($products)>0): ?>
<?php while($p=mysqli_fetch_assoc($products)): ?>

<div class="card">
    <?php if($p['quantity'] <= 0): ?>
<div style="
position:absolute;
top:10px;
left:10px;
background:black;
color:white;
padding:5px 10px;
border-radius:6px;
font-size:12px;">
SOLD OUT
</div>
<?php endif; ?>

    <?php if($p['food_type']=='surplus'): ?>
        <div class="badge"><?= $p['discount_percent'] ?>% OFF</div>
    <?php endif; ?>

    <!-- CLICKABLE IMAGE -->
    <a href="product.php?id=<?= $p['id'] ?>">
        <img src="<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
    </a>

    <div class="card-body">

        <!-- CLICKABLE TITLE -->
        <h4>
            <a href="product.php?id=<?= $p['id'] ?>" 
               style="text-decoration:none;color:#333;">
               <?= htmlspecialchars($p['name']) ?>
            </a>
        </h4>

        <p class="price">Rs <?= number_format($p['price'],2) ?></p>
        

        <div class="btns">
            <a href="product.php?id=<?= $p['id'] ?>" class="btn buy">
                View
            </a>

            <a href="product.php?id=<?= $p['id'] ?>" class="btn cart">
                Cart
            </a>
        </div>

    </div>
</div>

<?php endwhile; ?>
<?php else: ?>
<p>No products found.</p>
<?php endif; ?>
</div>


</div>

<!-- RIGHT SIDEBAR -->
<div class="sidebar">

<div class="side-box">
<h4>🔥 Top Products (7 Days)</h4>
<?php if($topFoods && mysqli_num_rows($topFoods)>0): ?>
<?php while($t=mysqli_fetch_assoc($topFoods)): ?>
<a href="product.php?id=<?= $t['id'] ?>" style="text-decoration:none;color:inherit;">
<div class="small-card">
<img src="<?= $t['image'] ?>">
<div>
<strong><?= $t['name'] ?></strong><br>
<small><?= $t['total'] ?> sold</small>
</div>
</div>
</a>
<?php endwhile; ?>
<?php else: ?>
<small>No weekly sales</small>
<?php endif; ?>
</div>

<div class="side-box">
<h4>🏪 Top Vendors (7 Days)</h4>
<?php if($topVendors && mysqli_num_rows($topVendors)>0): ?>
<?php while($v=mysqli_fetch_assoc($topVendors)): ?>
<a href="vendor.php?email=<?= urlencode($v['vendor_email']) ?>" style="text-decoration:none;color:inherit;">
<div class="small-card">
<div style="width:45px;height:45px;border-radius:50%;background:#ff5722;color:white;display:flex;align-items:center;justify-content:center;font-weight:bold">
<?= strtoupper($v['vendor_email'][0]) ?>
</div>
<div></div>
</a>
<strong><?= explode('@',$v['vendor_email'])[0] ?></strong><br>
<small><?= $v['total'] ?> sales</small>
</div>
</div>
<?php endwhile; ?>
<?php else: ?>
<small>No vendor sales</small>
<?php endif; ?>
</div>

</div>

</div>
</div>
<script>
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
<?php include 'footer.php'; ?>
</body>
</html>