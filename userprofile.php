<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");

if(!isset($_SESSION['email'])){
    header("Location: loginpage.php");
    exit;
}

$email = $_SESSION['email'];
$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE email='$email'"));

if(isset($_POST['update'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $city = mysqli_real_escape_string($conn,$_POST['city']);
    $region = mysqli_real_escape_string($conn,$_POST['region']);

    // profile image upload
    if(!empty($_FILES['profile_pic']['name'])){
        $image = "uploads/".time().$_FILES['profile_pic']['name'];
        move_uploaded_file($_FILES['profile_pic']['tmp_name'],$image);

        mysqli_query($conn,"
            UPDATE users SET
            name='$name',
            address='$address',
            city='$city',
            region='$region',
            profile_pic='$image'
            WHERE email='$email'
        ");
    } else {
        mysqli_query($conn,"
            UPDATE users SET
            name='$name',
            address='$address',
            city='$city',
            region='$region'
            WHERE email='$email'
        ");
    }

    header("Location: userprofile.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<style>
body{font-family:Inter;background:#f4f6f9}
.container{max-width:700px;margin:auto;padding:40px}
.card{
     background: var(--bg-card);;
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 30px rgba(0,0,0,.08);
}
.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
}
input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:8px;
}
button{
    padding:10px 20px;
    background:#ff5722;
    color:white;
    border:none;
    border-radius:8px;
}
</style>
</head>
<body>

<div class="container">
<div class="card">

<h2>My Profile</h2>

<img src="<?= $user['profile_pic'] ?: 'default.png' ?>" class="profile-img"><br><br>

<form method="post" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name" value="<?=$user['name']?>" required>

<label>Address</label>
<input type="text" name="address" value="<?=$user['address']?>">

<label>City</label>
<input type="text" name="city" value="<?=$user['city']?>">

<label>Region</label>
<input type="text" name="region" value="<?=$user['region']?>">

<label>Profile Picture</label>
<input type="file" name="profile_pic">

<br>
<button name="update">Update Profile</button>
</form>

</div>
</div>

</body>
</html>