<?php
session_start();

if(isset($_POST['theme'])){
    $_SESSION['theme'] = $_POST['theme'];
    header("Location: vendordashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Choose Theme</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<?php include 'theme_style.php'; ?>
</head>

<body class="<?= $_SESSION['theme'] ?? 'light' ?>">

<div style="
    max-width:400px;
    margin:80px auto;
    padding:30px;
    background:white;
    border-radius:16px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.1)
">

<h2>Select Theme</h2>

<form method="POST">
    <button name="theme" value="light"
        style="padding:10px 20px;margin:10px;border:none;border-radius:8px;cursor:pointer;">
        ☀ Light
    </button>

    <button name="theme" value="dark"
        style="padding:10px 20px;margin:10px;border:none;border-radius:8px;cursor:pointer;">
        🌙 Dark
    </button>
</form>

</div>

</body>
</html>