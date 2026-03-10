<?php
session_start();
$conn = new mysqli('localhost','root','','food2save');

if (!isset($_SESSION['temp_email'])) {
    header("Location: signuppage.php"); exit;
}

$email = $_SESSION['temp_email'];

if ($_POST['otp']) {
    $otp_input = $_POST['otp'];
    
    $check = $conn->query("SELECT * FROM users WHERE email='$email' AND otp='$otp_input' AND otp_expiry > NOW()");
    
    // 🎓 DEMO MODE: Allow 123456 for college project
    $demo_otp_verified = ($otp_input == '123456');
    
    if ($demo_otp_verified || $check->num_rows > 0) {
        $conn->query("UPDATE users SET is_verified=1, otp=NULL, otp_expiry=NULL WHERE email='$email'");
        
        // Create vendor record if needed
        $user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
        if ($user['role'] == 'vendor') {
            $name = $user['name'];
            $phone = $user['phone'];
            $address = $user['address'];
            $shop_name = $conn->real_escape_string($name);
            $conn->query("INSERT INTO vendors (name, email, shop_name, phone, address, profile_image, is_verified, created_at) 
                         VALUES ('$name', '$email', '$shop_name', '$phone', '$address', 'default.png', 1, NOW())");
        }
        
        unset($_SESSION['temp_email']);
        echo "<script>alert('Email verified successfully! You can now login.'); window.location='loginpage.php';</script>";
    } else {
        echo "<script>alert('Invalid or expired OTP! Try demo OTP: 123456'); history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP - Food2Save</title>
    <style>/* Same CSS as before */</style>
</head>
<body>
    <div class="container">
        <h2>🔐 Verify Email</h2>
        <p>Enter 6-digit code sent to <strong><?php echo $_SESSION['temp_email']; ?></strong></p>
        <p style="color:#f97316"><strong>💡 Demo OTP: 123456</strong> (for testing)</p>
        
        <form method="POST">
            <input type="number" name="otp" maxlength="6" placeholder="Enter 6-digit OTP" 
                   style="width:250px;padding:15px;font-size:18px;border:2px solid #ddd;border-radius:10px;text-align:center" required>
            <br><br>
            <button type="submit" class="btn">✅ Verify OTP</button>
        </form>
        
        <p style="margin-top:20px"><a href="resend_otp.php">📧 Resend OTP</a></p>
    </div>
</body>
</html>
