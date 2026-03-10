<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'food2save');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect POST data
$name = $_POST['name'];
$email = $_POST['email'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$role = $_POST['role'];

// 🔐 SECURITY: Hash password + SQL injection prevention
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$email = $conn->real_escape_string($email);
$name = $conn->real_escape_string($name);
$dob = $conn->real_escape_string($dob);
$gender = $conn->real_escape_string($gender);
$address = $conn->real_escape_string($address);
$phone = $conn->real_escape_string($phone);
$role = $conn->real_escape_string($role);

// Check if email already exists
$check_email = "SELECT email FROM users WHERE email = '$email'";
$result = $conn->query($check_email);

if ($result->num_rows > 0) {
    echo "<script>alert('Email already registered!'); window.location.href='signuppage.php';</script>";
    exit();
}

mysqli_autocommit($conn, FALSE);

try {
    // STEP 1: Insert into USERS table (ALL fields from your table)
    $otp = rand(100000, 999999); // Generate OTP
    $sql_users = "INSERT INTO users (name, email, dob, gender, address, phone, password, role, green_points, otp, is_verified, created_at, region, city) 
                  VALUES ('$name', '$email', '$dob', '$gender', '$address', '$phone', '$hashed_password', '$role', 0, $otp, 0, NOW(), '', '')";
    
    if (!$conn->query($sql_users)) {
        throw new Exception("Users insert failed: " . $conn->error);
    }
    
    // STEP 2: If VENDOR role, insert into VENDORS table
    if ($role === 'vendor') {
        $shop_name = $conn->real_escape_string($name); // Use name as shop_name
        $sql_vendors = "INSERT INTO vendors (name, email, shop_name, phone, address, profile_image, is_verified, created_at) 
                       VALUES ('$name', '$email', '$shop_name', '$phone', '$address', 'default.png', 0, NOW())";
        
        if (!$conn->query($sql_vendors)) {
            throw new Exception("Vendors insert failed: " . $conn->error);
        }
    }
    
    mysqli_commit($conn);
    
    // For VENDORS: Auto-verify (skip OTP) OR send OTP email/SMS
    if ($role === 'vendor') {
        echo "<script>alert('Vendor registration successful! Please verify via email or contact admin.'); window.location.href='loginpage.php';</script>";
    } else {
        echo "<script>alert('Registration successful! Check your email for OTP.'); window.location.href='loginpage.php';</script>";
    }
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "<script>alert('Registration failed: " . addslashes($e->getMessage()) . "'); window.location.href='signuppage.php';</script>";
}

$conn->close();
?>
