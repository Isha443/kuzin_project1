<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'vendor') {
    header("Location: loginpage.php");
    exit();
}

$con = mysqli_connect('localhost', 'root', '', 'food2save');
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch product data
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $query = "SELECT * FROM products WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
} else {
    header("Location: vendordashboard.php");
    exit();
}

// Update product data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $expiration_time = mysqli_real_escape_string($con, $_POST['expiration_time']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
    
    // Handle Image Upload
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    if ($image) {
        $image_folder = "uploads/" . basename($image);
        move_uploaded_file($image_tmp, $image_folder);
    } else {
        $image_folder = $product['image']; // Keep the old image if no new one uploaded
    }

    $update_query = "UPDATE products 
SET name = ?, category = ?, price = ?, description = ?, expiry_time = ?, quantity = ?, image = ? 
WHERE id = ?";
    $update_stmt = $con->prepare($update_query);
    $expiry_time = date('Y-m-d H:i:s', strtotime("+".$expiration_time." hours"));

$category = $_POST['category'];

$update_stmt->bind_param(
    'ssdssisi',
    $name,
    $category,
    $price,
    $description,
    $expiry_time,
    $quantity,
    $image_folder,
    $product_id
);
    
    if ($update_stmt->execute()) {
        header("Location: vendordashboard.php?edit_success=1");
        exit();
    } else {
        $error = "Error updating product: " . $update_stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Food2Save</title>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="footer.css">
     <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: var(--bg-main);
    color: #333;
}

/* HEADER */
header {
    background: #ff5722;
    padding: 20px;
    text-align: center;
    color: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

header h1 {
    font-size: 28px;
}

nav ul {
    list-style: none;
    margin-top: 10px;
}

nav ul li {
    display: inline-block;
    margin: 0 15px;
}

nav ul li a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

nav ul li a:hover {
    color: #ffd54f;
}

/* FORM CARD */
.container {
    max-width: 600px;
    margin: 50px auto;
    background: white;
    color: var(--text-primary);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #ff5722;
    margin-bottom: 25px;
}

/* FORM ELEMENTS */
label {
    font-weight: 600;
    margin-top: 15px;
    display: block;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 14px;
    transition: 0.3s;
}

input:focus, select:focus, textarea:focus {
    border-color: #ff5722;
    outline: none;
    box-shadow: 0 0 0 3px rgba(255,87,34,0.15);
}

textarea {
    resize: none;
    height: 90px;
}

/* BUTTON */
button {
    width: 100%;
    margin-top: 25px;
    padding: 14px;
    background: linear-gradient(135deg, #ff5722, #ff7043);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(255,87,34,0.3);
}

/* ERROR MESSAGE */
.error {
    background: #ffe0e0;
    color: #c62828;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

/* RESPONSIVE */
@media (max-width: 600px) {
    .container {
        margin: 20px;
        padding: 20px;
    }
}
</style>
    <?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
    <!-- <header>
        <h1>Edit Product - Food2Save</h1>
        <nav>
            <ul>
                <li><a href="vendordashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header> -->
    <?php include 'navbar.php'; ?>
    <main>
        <div class="container">
            <h2>Edit Product</h2>
            <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
            <form action="edit_product.php?product_id=<?php echo $product['id']; ?>" method="POST" enctype="multipart/form-data">
                <label for="name">Product Name:</label>
                <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
                
                <label for="price">Price (Rs.):</label>
                <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

                <label for="description">Description:</label>
                <textarea name="description" required><?php echo $product['description']; ?></textarea>
                <label>Category:</label>
<select name="category" required>
    <option value="Pizza" <?php if($product['category']=='Pizza') echo 'selected'; ?>>Pizza</option>
    <option value="Burger" <?php if($product['category']=='Burger') echo 'selected'; ?>>Burger</option>
    <option value="Momo" <?php if($product['category']=='Momo') echo 'selected'; ?>>Momo</option>
    <option value="Biryani" <?php if($product['category']=='Biryani') echo 'selected'; ?>>Biryani</option>
    <option value="Drinks" <?php if($product['category']=='Drinks') echo 'selected'; ?>>Drinks</option>
    <option value="Bakery" <?php if($product['category']=='Bakery') echo 'selected'; ?>>Bakery</option>
    <option value="Desserts" <?php if($product['category']=='Desserts') echo 'selected'; ?>>Desserts</option>
    <option value="Snacks" <?php if($product['category']=='Snacks') echo 'selected'; ?>>Snacks</option>
    <option value="Veg" <?php if($product['category']=='Veg') echo 'selected'; ?>>Veg</option>
    <option value="Non-Veg" <?php if($product['category']=='Non-Veg') echo 'selected'; ?>>Non-Veg</option>
</select>
                
                <label for="expiration_time">Expiration Time (hours):</label>
                 <?php 
$hours = 0;
if (!empty($product['expiry_time'])) {
    $hours = max(0, round((strtotime($product['expiry_time']) - time()) / 3600));
}
?>
<input type="number" name="expiration_time" value="<?php echo $hours; ?>" required>
                 
                 <label for="quantity">Quantity:</label>
                 <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required min="1">
                
                <label for="image">Product Image:</label>
                <input type="file" name="image" accept="image/*">
                
                <button type="submit">Update Product</button>
            </form>
        </div>
    </main>
    <?php include 'footer.php'; ?>
   
</body>
</html>
