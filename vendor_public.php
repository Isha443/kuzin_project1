<?php
$conn = mysqli_connect("localhost", "root", "", "food2save");
if (!$conn) die("DB Error");

/* ---------- GET VENDOR EMAIL ---------- */
if (!isset($_GET['email'])) {
    die("Vendor not found");
}

$email = mysqli_real_escape_string($conn, $_GET['email']);

/* ---------- FETCH VENDOR ---------- */
$vendorQ = mysqli_query($conn, "SELECT * FROM vendors WHERE email='$email'");
if (mysqli_num_rows($vendorQ) == 0) {
    die("Vendor does not exist");
}
$vendor = mysqli_fetch_assoc($vendorQ);

/* ---------- FETCH PRODUCTS ---------- */
$products = mysqli_query(
    $conn,
    "SELECT * FROM products 
     WHERE vendor_email='$email' AND is_purchased=0
     ORDER BY expiry_time ASC"
);

/* ---------- STATS ---------- */
$totalProducts = mysqli_num_rows($products);
$sold = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) c FROM products 
         WHERE vendor_email='$email' AND is_purchased=1"
    )
)['c'];
?>
<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($vendor['shop_name']) ?> | Vendor</title>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;font-family:Inter}
body{margin:0;background:#f4f6fb}

/* Header */
.header{
    background:white;
    padding:30px;
    display:flex;
    gap:25px;
    align-items:center;
    border-radius:0 0 20px 20px
}
.header img{
    width:120px;height:120px;
    border-radius:50%;object-fit:cover
}
.header h1{margin:0}
.badge{color:green;font-size:14px}

/* Stats */
.stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin:30px
}
.stat{
    background:white;
    padding:20px;
    border-radius:14px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,.05)
}

/* Products */
.container{padding:30px}
.products{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:20px
}
.card{
    background:white;
    border-radius:14px;
    padding:15px;
    box-shadow:0 10px 25px rgba(0,0,0,.06)
}
.card img{
    width:100%;
    height:160px;
    border-radius:10px;
    object-fit:cover
}
.card h4{margin:10px 0 5px}
.price{color:#6366f1;font-weight:600}
.timer{color:#ef4444;font-size:13px}
.btn{
    display:inline-block;
    margin-top:10px;
    padding:8px 12px;
    background:#6366f1;
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-size:14px
}
</style>
</head>

<body>
<?php include 'navbar.php'; ?>

<!-- HEADER -->
<div class="header">
    <img src="../uploads/vendors/<?= $vendor['profile_image'] ?: 'default.png' ?>">
    <div>
        <h1><?= htmlspecialchars($vendor['shop_name']) ?></h1>
        <p><?= htmlspecialchars($vendor['address']) ?></p>
        <?php if($vendor['is_verified']): ?>
            <div class="badge">✔ Verified Vendor</div>
        <?php endif; ?>
    </div>
</div>

<!-- STATS -->
<div class="stats">
    <div class="stat"><h2><?= $totalProducts ?></h2>Active Listings</div>
    <div class="stat"><h2><?= $sold ?></h2>Orders Completed</div>
    <div class="stat"><h2><?= rand(4,5) ?>★</h2>Rating</div>
</div>

<!-- PRODUCTS -->
<div class="container">
<h2>Available Food</h2>

<div class="products">
<?php while($p = mysqli_fetch_assoc($products)): ?>
<div class="card">
    <img src="<?= $p['image'] ?>">
    <h4><?= htmlspecialchars($p['name']) ?></h4>
    <div class="price">Rs <?= $p['price'] ?></div>
    <div class="timer">
        ⏱ <?= ceil((strtotime($p['expiry_time']) - time())/60) ?> mins left
    </div>
    <a class="btn" href="product_details.php?id=<?= $p['id'] ?>">View</a>
</div>
<?php endwhile; ?>
</div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
