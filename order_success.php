<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Placed | Kuzin</title>

<style>
body{
    margin:0;
    background:#f1f3f6;
    font-family:'Segoe UI', Arial;
}

/* ---------- PAGE ---------- */
.success-wrapper{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* ---------- CARD ---------- */
.success-card{
    background:#fff;
    padding:40px 30px;
    border-radius:10px;
    width:420px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* ---------- ICON ---------- */
.check-icon{
    width:80px;
    height:80px;
    background:#4caf50;
    border-radius:50%;
    margin:0 auto 20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    color:white;
}

/* ---------- TEXT ---------- */
.success-card h2{
    margin:10px 0;
    color:#333;
}

.success-card p{
    color:#666;
    font-size:14px;
    line-height:1.6;
}

/* ---------- BUTTONS ---------- */
.btn-group{
    margin-top:25px;
    display:flex;
    gap:12px;
    justify-content:center;
}

.btn{
    padding:12px 18px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}

.btn-primary{
    background:#ff5722;
    color:white;
}

.btn-primary:hover{
    background:#e64a19;
}

.btn-outline{
    border:1px solid #ddd;
    color:#333;
}

.btn-outline:hover{
    background:#f5f5f5;
}

@media(max-width:500px){
    .success-card{
        width:90%;
    }
}
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>
<?php
$orderId = $_GET['order_id'] ?? '';
?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Order Successful!',
    text: 'Your Order ID is #<?= $orderId ?>',
    confirmButtonColor: '#ff5722'
});
</script>

<div class="success-wrapper">

    <div class="success-card">

        <div class="check-icon">✔</div>

        <h2>Order Placed Successfully!</h2>
        <p>
<b>Order ID:</b> #<?= $orderId ?><br>
<b>Order Date:</b> <?= date("d M Y, h:i A"); ?>
</p>


        <p>
            Thank you for shopping with <b>Kuzin</b> 🥗<br>
            Your order has been confirmed and will be processed shortly.
        </p>

        <div class="btn-group">
            <a href="homepage.php" class="btn btn-primary">
                Continue Shopping
            </a>

            <a href="#" class="btn btn-outline">
                View Orders
            </a>
        </div>

    </div>

</div>

</body>
</html>
