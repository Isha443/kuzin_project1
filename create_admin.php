<?php
$con = mysqli_connect('localhost', 'root', '', 'food2save');

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Admin credentials
$name = 'Admin Name';
$email = 'admin@example.com';
$password = password_hash('adminpassword', PASSWORD_BCRYPT);
$role = 'admin';

// Insert admin into the database
$query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
if (mysqli_query($con, $query)) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . mysqli_error($con);
}

mysqli_close($con);
?>

