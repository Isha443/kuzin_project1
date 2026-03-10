<!--For deleting the dashboard.php (dashboard ) info of users-->


<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginpage.php");
    exit();
}

$con = mysqli_connect('localhost', 'root', '', 'food2save');
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if an ID is passed
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Prepare and execute delete query
    $query = "DELETE FROM users WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $user_id);

    if ($stmt->execute()) {
        // Redirect back to the user management page
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: Could not delete the user.";
    }
} else {
    echo "No user ID provided.";
}
?>
