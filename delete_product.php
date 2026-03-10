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

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch product details to get the image path
    $query = "SELECT * FROM products WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        // Delete the product's image file
        if (file_exists($product['image'])) {
            unlink($product['image']); // Remove the image from the server
        }

        // Delete the product from the database
        $delete_query = "DELETE FROM products WHERE id = ?";
        $stmt = $con->prepare($delete_query);
        $stmt->bind_param('i', $product_id);

        if ($stmt->execute()) {
            header("Location: vendordashboard.php");
            exit();
        } else {
            echo "Error: Could not delete the product.";
        }
    } else {
        echo "Product not found.";
        exit();
    }
} else {
    echo "Product ID not provided.";
    exit();
}
?>
