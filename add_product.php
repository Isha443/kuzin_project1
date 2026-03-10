<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'vendor') {
    header("Location: loginpage.php"); exit;
}

$con = new mysqli("localhost","root","","food2save");
if ($con->connect_error) die("DB Error");
$vendor_email = $_SESSION['email'];

$getVendor = $con->prepare("SELECT id FROM vendors WHERE email=?");
$getVendor->bind_param("s", $vendor_email);
$getVendor->execute();
$result = $getVendor->get_result();

if ($result->num_rows == 0) {
    die("Vendor not found");
}

$row = $result->fetch_assoc();
$vendor_id = $row['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = $_POST['name'];
    $price       = floatval($_POST['price']);
    $quantity    = intval($_POST['quantity']);
    $category    = $_POST['category'];
    $description = $_POST['description'];
    $food_type   = $_POST['food_type'];
    $vendor      = $_SESSION['email'];

    $discount = ($food_type === 'surplus') ? intval($_POST['discount_percent']) : 0;
    if ($food_type === 'surplus') {
    $expiry_time = date(
        'Y-m-d H:i:s',
        strtotime("+".intval($_POST['expiration_time'])." hours")
    );
} else {
    $expiry_time = date('Y-m-d H:i:s', strtotime("+1 year"));
}


    /* IMAGE */
    $dir = "uploads/";
    if (!is_dir($dir)) mkdir($dir,0777,true);
    $img = $dir.time().'_'.basename($_FILES['image']['name']);

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $img)) {
        $error = "Image upload failed";
    } else {
$stmt = $con->prepare("
INSERT INTO products
(vendor_id, name, price, description, quantity, category, expiry_time,
 lat, lng, image, vendor_email, food_type, discount_percent)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$lat = 0;
$lng = 0;

$stmt->bind_param(
"isdisssddsssi",
$vendor_id,
$name,
$price,
$description,
$quantity,
$category,
$expiry_time,
$lat,
$lng,
$img,
$vendor_email,
$food_type,
$discount
);

        if ($stmt->execute()) {
            header("Location: vendordashboard.php?added=1");
            exit;
        } else {
            $error = "Database error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="footer.css">
<style>
body{ background: var(--bg-main);font-family:Inter}
.form-box{
    max-width:520px;margin:40px auto;
    background:#fff;padding:25px;
    border-radius:14px;box-shadow:0 8px 20px rgba(0,0,0,.08)
}
h2{text-align:center;color:#ff5722}
label{font-weight:600;margin-top:12px;display:block}
input,select,textarea{
    width:100%;padding:10px;margin-top:6px;
    border-radius:8px;border:1px solid #ddd
}
button{
    width:100%;margin-top:18px;
    padding:12px;background:#ff5722;
    color:#fff;border:none;border-radius:10px;
    font-size:16px;cursor:pointer
}
.surplus{display:none}
.error{color:red;text-align:center}
</style>

<script>
function toggleSurplus(){
    var foodType = document.getElementById("food_type").value;
    document.querySelector('.surplus').style.display =
        foodType === 'surplus' ? 'block' : 'none';
}
</script>
<?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
<?php include 'navbar.php'; ?>
<div class="form-box">
<h2>Add Food Item</h2>
<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="POST" enctype="multipart/form-data">
<label>Name</label>
<input name="name" required>

<label>Price (Rs)</label>
<input type="number" step="0.01" name="price" required>

<label>Quantity</label>
<input type="number" name="quantity" required>

<label>Category:</label>
<select name="category" required>
    <option value="">-- Select Category --</option>
    <option value="Pizza">Pizza</option>
    <option value="Burger">Burger</option>
    <option value="Momo">Momo</option>
    <option value="Biryani">Biryani</option>
    <option value="Drinks">Drinks</option>
    <option value="Bakery">Bakery</option>
    <option value="Desserts">Desserts</option>
    <option value="Snacks">Snacks</option>
    <option value="Veg">Veg</option>
    <option value="Non-Veg">Non-Veg</option>
    <option value="Thakali">Thakali</option>
    <option value="Newari">Newari</option>
    <option value="Chinese">Chinese</option>
    <option value="Fast Food">Fast Food</option>
    <option value="Healthy">Healthy</option>
    <option value="Street Food">Street Food</option>
</select>

<label>Description</label>
<textarea name="description" required></textarea>

<label>Food Type</label>
<select name="food_type" id="food_type" onchange="toggleSurplus()">
<option value="regular">Regular</option>
<option value="surplus">Surplus</option>
</select>

<div class="surplus">
<label>Discount (%)</label>
<input type="number" name="discount_percent" min="0" max="90">

<label>Expires In (Hours)</label>
<input type="number" name="expiration_time">
</div>

<label>Image</label>
<input type="file" name="image" required>

<button>Add Product</button>
</form>
</div>
</body>
</html>
