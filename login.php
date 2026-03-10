<?php
session_start();

$con = mysqli_connect("localhost", "root", "", "food2save");
if (!$con) {
    die("Database connection failed");
}

/* CHECK FORM SUBMISSION */
if (isset($_POST['email']) && isset($_POST['password'])) {

    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password']; // Don't escape, needed for verification

    /* FETCH USER */
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        // 🔐 SECURITY: Verify password using password_verify()
        if (password_verify($password, $user['password'])) {
            
            // Password correct - Create session
            $_SESSION['email'] = $user['email'];
            $_SESSION['role']  = $user['role'];
            $_SESSION['name']  = $user['name'];

            /* ROLE BASED REDIRECT */
            if ($user['role'] === 'user') {
                header("Location: homepage.php");
            } 
            elseif ($user['role'] === 'vendor') {
                header("Location: vendordashboard.php");
            } 
            elseif ($user['role'] === 'admin') {

    // Extra security: allow only one admin
    $adminCheck = mysqli_query($con,"SELECT COUNT(*) c FROM users WHERE role='admin'");
    $count = mysqli_fetch_assoc($adminCheck)['c'];
    

    if($count == 1){
        header("Location: dashboard.php");
    } else {
        $_SESSION['msg'] = "Admin configuration error";
        header("Location: loginpage.php");
    }
}
            else {
                $_SESSION['msg'] = "Invalid user role";
                header("Location: loginpage.php");
            }
            exit;

        } else {
            // Password wrong
            $_SESSION['msg'] = "Invalid email or password";
            header("Location: loginpage.php");
            exit;
        }

    } else {
        // Email not found
        $_SESSION['msg'] = "Invalid email or password";
        header("Location: loginpage.php");
        exit;
    }
}
?>