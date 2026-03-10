<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginpage.php");
    exit();
}

$con = mysqli_connect("localhost","root","","food2save");
if(!$con) die("DB Error");

/* ===== STATS ===== */
$totalUsers   = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) c FROM users"))['c'];
$totalVendors = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) c FROM vendors"))['c'];
$totalProducts= mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) c FROM products"))['c'];
$totalOrders  = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) c FROM `orders`"))['c'];
$totalGreen   = mysqli_fetch_assoc(mysqli_query($con,"SELECT SUM(green_points) g FROM users"))['g'] ?? 0;

/* ===== USERS ===== */
$users = mysqli_query($con,"SELECT id,email,role,created_at FROM users ORDER BY id DESC LIMIT 8");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | Kuzin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;font-family:Inter}
body{margin:0;background:#fff7ed}

/* ===== LAYOUT ===== */
.wrapper{display:flex;height:100vh}
.sidebar{
    width:240px;background:#ff5722;color:white;
    padding:25px;position:fixed;height:100vh
}
.sidebar h2{margin:0 0 30px}
.sidebar a{
    display:block;color:white;text-decoration:none;
    padding:12px;border-radius:10px;margin-bottom:8px;
    font-size:15px
}
.sidebar a:hover,.sidebar a.active{background:#e64a19}

.main{
    margin-left:260px;
    padding:25px;
    width:calc(100% - 260px)
}

/* ===== HEADER ===== */
.header{
    background:white;
    padding:20px;
    border-radius:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 25px rgba(0,0,0,.05)
}
.header h1{margin:0;font-size:24px}

/* ===== STATS ===== */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin:25px 0
}
.stat{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.06)
}
.stat h3{margin:0;font-size:26px;color:#ff5722}
.stat span{font-size:14px;color:#555}

/* ===== TABLE ===== */
.card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,.06)
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px
}
th,td{
    padding:12px;
    border-bottom:1px solid #eee;
    font-size:14px
}
th{background:#fff3e0;text-align:left}
.btn{
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
    color:white;
    background:#ff5722
}
.btn.del{background:#dc2626}

/* ===== FOOTER ===== */
.footer{
    text-align:center;
    padding:15px;
    color:#777;
    margin-top:30px
}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Kuzin Admin</h2>
    <a class="active">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="vendors.php">Vendors</a>
    <a href="analytics.php">Analytics</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- HEADER -->
<div class="header">
    <h1>Dashboard Overview</h1>
    <div><?= date("l, d M Y") ?></div>
</div>

<!-- STATS -->
<div class="stats">
    <div class="stat"><h3><?= $totalUsers ?></h3><span>Total Users</span></div>
    <div class="stat"><h3><?= $totalVendors ?></h3><span>Vendors</span></div>
    <div class="stat"><h3><?= $totalProducts ?></h3><span>Products</span></div>
    <div class="stat"><h3><?= $totalOrders ?></h3><span>Orders</span></div>
    <div class="stat"><h3><?= $totalGreen ?></h3><span>🌱 Green Points Saved</span></div>
</div>

<!-- USERS -->
<div class="card">
    <h3>Recent Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Role</th>
            <th>Joined</th>
            <th>Action</th>
        </tr>
        <?php while($u=mysqli_fetch_assoc($users)): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= ucfirst($u['role']) ?></td>
            <td><?= date("d M Y",strtotime($u['created_at'])) ?></td>
            <td>
                <a class="btn" href="edituser.php?id=<?= $u['id'] ?>">Edit</a>
                <a class="btn del" href="deleteuser.php?id=<?= $u['id'] ?>"
                   onclick="return confirm('Delete user?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="footer">
    © <?= date("Y") ?> Kuzin Admin Panel · Built for Food Sustainability 🌱
</div>

</div>
</div>

</body>
</html>
