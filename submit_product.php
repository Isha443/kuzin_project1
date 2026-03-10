<?php
// submit_product.php (or add_product.php)

// Start the session
session_start();

// Check if the vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

// Connect to the database
$conn = new mysqli("localhost", "root", "", "food2save");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$productName = $_POST['productName'];
$productPrice = $_POST['productPrice'];
$productDescription = $_POST['productDescription'];
$expirationTime = $_POST['expirationTime'];
$vendorId = $_SESSION['vendor_id']; // Get the logged-in vendor's ID

// Validate input (basic validation)
if (empty($productName) || empty($productPrice) || empty($productDescription) || empty($expirationTime)) {
    die("All fields are required.");
}

if (!is_numeric($productPrice) || $productPrice <= 0) {
    die("Price must be a valid number greater than 0.");
}

if (!is_numeric($expirationTime) || $expirationTime <= 0) {
    die("Expiration time must be a valid number greater than 0.");
}

// Insert the product into the database
$sql = "INSERT INTO products (vendor_id, name, price, description, expiration_time) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isdsi", $vendorId, $productName, $productPrice, $productDescription, $expirationTime);

if ($stmt->execute()) {
    echo "Product added successfully!";
    // Redirect to the vendor dashboard or product list
    header("Location: vendor_dashboard.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>