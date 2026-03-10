<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'vendor') {
    header("Location: loginpage.php");
    exit;
}

$con = new mysqli("localhost","root","","food2save");
if($con->connect_error) die("DB Error");

$email = $_SESSION['email'];

/* FETCH VENDOR DATA */
$stmt = $con->prepare("SELECT * FROM vendors WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();
$vendor = $result->fetch_assoc();

/* UPDATE PROFILE */
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $shop_name = $_POST['shop_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    /* IMAGE UPLOAD */
    if(!empty($_FILES['profile_image']['name'])){
        $imageName = time()."_".$_FILES['profile_image']['name'];
        $target = "../uploads/vendors/".$imageName;
        move_uploaded_file($_FILES['profile_image']['tmp_name'],$target);

        $stmt = $con->prepare("UPDATE vendors 
            SET name=?, shop_name=?, phone=?, address=?, profile_image=? 
            WHERE email=?");
        $stmt->bind_param("ssssss",$name,$shop_name,$phone,$address,$imageName,$email);

    } else {

        $stmt = $con->prepare("UPDATE vendors 
            SET name=?, shop_name=?, phone=?, address=? 
            WHERE email=?");
        $stmt->bind_param("sssss",$name,$shop_name,$phone,$address,$email);
    }

    $stmt->execute();
    header("Location: vendordashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<style>
body{
    font-family:Inter;
    background:#f3f4f6;
    display:flex;
    justify-content:center;
    padding:50px;
}
.form-box{
    background:white;
    padding:30px;
    border-radius:16px;
    width:420px;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
}
h2{text-align:center;margin-bottom:20px}
input,textarea{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ddd;
}
button{
    width:100%;
    padding:12px;
    border:none;
    background:#f97316;
    color:white;
    font-weight:600;
    border-radius:10px;
    cursor:pointer;
}
img{
    width:90px;height:90px;
    border-radius:50%;
    display:block;
    margin:0 auto 15px;
    object-fit:cover;
}
</style>
</head>
<body>

<div class="form-box">
<h2>Edit Vendor Profile</h2>

<form method="POST" enctype="multipart/form-data">

<img src="../uploads/vendors/<?= $vendor['profile_image'] ?? 'default.png' ?>">

<input type="text" name="name" 
value="<?= htmlspecialchars($vendor['name']) ?>" 
placeholder="Your Name" required>

<input type="text" name="shop_name" 
value="<?= htmlspecialchars($vendor['shop_name']) ?>" 
placeholder="Shop Name" required>

<input type="text" name="phone" 
value="<?= htmlspecialchars($vendor['phone']) ?>" 
placeholder="Phone Number" required>

<textarea name="address" placeholder="Address" required><?= htmlspecialchars($vendor['address']) ?></textarea>

<input type="file" name="profile_image">

<button type="submit" name="update">Update Profile</button>

</form>
</div>

</body>
</html>