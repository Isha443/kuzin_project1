<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'food2save');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hash password
    $role = mysqli_real_escape_string($con, $_POST['role']);

    // Insert user into database
    $query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
    if (mysqli_query($con, $query)) {
        echo "Registration successful!";
        header("Location:dashboard.php");
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
