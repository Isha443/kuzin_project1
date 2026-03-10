 <?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");

if(!isset($_SESSION['email'])){
    header("Location: loginpage.php");
    exit;
}
$user_email = $_SESSION['email'];

$user_res = mysqli_query($conn,"SELECT id FROM users WHERE email='$user_email'");
if(!$user_res || mysqli_num_rows($user_res)==0){
    die("User not found");
}
$user_row = mysqli_fetch_assoc($user_res);
$user_id = $user_row['id'];
// --- Update Quantity ---
if(isset($_POST['update_qty'])){
    $product_id = intval($_POST['product_id']);
    $action = $_POST['action'];
    $user_email = $_SESSION['email'];

    if($action == 'plus'){
        mysqli_query($conn,"UPDATE cart SET quantity = quantity + 1 WHERE user_email='$user_email' AND product_id=$product_id");
    } elseif($action == 'minus'){
        mysqli_query($conn,"UPDATE cart SET quantity = quantity - 1 WHERE user_email='$user_email' AND product_id=$product_id");
        mysqli_query($conn,"DELETE FROM cart WHERE user_email='$user_email' AND product_id=$product_id AND quantity <= 0");
    }

    header("Location: cart.php");
    exit;
}

// --- Remove Item ---
if(isset($_POST['cancel_item'])){
    $product_id = intval($_POST['product_id']);
    $reason = mysqli_real_escape_string($conn,$_POST['cancel_reason']);
    if(!empty($reason)){
        mysqli_query($conn,"DELETE FROM cart WHERE user_email='{$_SESSION['email']}' AND product_id=$product_id");
        $_SESSION['cancel_item_success'] = "Item canceled successfully. Reason: $reason";
    } else {
        $_SESSION['cancel_item_error'] = "Reason is required to cancel the item.";
    }
    header("Location: cart.php");
    exit;
}

// --- Place Order (COD / Only COD for now) ---
if(isset($_POST['pay_now'])){

    if(!isset($_POST['payment']) || empty($_POST['payment'])){
        $_SESSION['error'] = "Please select a payment method.";
        header("Location: cart.php");
        exit;
    }

    $payment_method = $_POST['payment'];

    if($payment_method === 'cod'){
        header("Location: cod_confirm.php");
        exit;
    }

    if($payment_method === 'card'){
        header("Location: card_payment.php");
        exit;
    }

    if($payment_method === 'esewa'){
        header("Location: esewa_payment.php");
        exit;
    }

        while($item = mysqli_fetch_assoc($cart_items)){
            $price = ($item['food_type'] === 'surplus') ? $item['price']*(1-$item['discount_percent']/100) : $item['price'];
            $total = $price * $item['quantity'];
            mysqli_query($conn, "
                INSERT INTO orders (user_id, product_id, product_name, price, quantity, total, order_date, vendor_id, status, total_price)
VALUES ($user_id, {$item['product_id']}, '', $price, {$item['quantity']}, $total, NOW(), 0, 'pending', $total)
            ");
        }

        mysqli_query($conn,"DELETE FROM cart WHERE user_email='$user_email'");
        $_SESSION['order_success'] = "Order placed successfully! Track it in My Orders.";
        header("Location: cart.php");
        exit;

    // For other payment methods, redirect to corresponding pages
    if($payment_method === 'card') header("Location: card_payment.php");
    if($payment_method === 'esewa') header("Location: esewa_payment.php");
    exit;}
    
/* =========================
   ADD TO CART FROM PRODUCT
========================= */
if(isset($_GET['add']) && isset($_SESSION['email'])){

    $product_id = intval($_GET['add']);
    $qty = max(1, intval($_GET['quantity'] ?? 1));
    $user_email = $_SESSION['email'];

    // Check if already exists
    $check = mysqli_query($conn,"
        SELECT * FROM cart 
        WHERE user_email='$user_email' 
        AND product_id=$product_id
    ");

    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn,"
            UPDATE cart 
            SET quantity = quantity + $qty
            WHERE user_email='$user_email' 
            AND product_id=$product_id
        ");
    } else {
        mysqli_query($conn,"
            INSERT INTO cart (user_email, product_id, quantity, added_at)
            VALUES ('$user_email', $product_id, $qty, NOW())
        ");
    }

    header("Location: cart.php");
    exit;
}
// --- Fetch Cart Items ---
$cart_query = mysqli_query($conn, "
    SELECT c.*, p.name, p.price, p.food_type, p.discount_percent, p.image, p.category
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_email='{$_SESSION['email']}'
");

$items = [];
$total = 0;
while($row = mysqli_fetch_assoc($cart_query)){
    $price = ($row['food_type'] === 'surplus') ? $row['price']*(1-$row['discount_percent']/100) : $row['price'];
    $row['final_price'] = $price;
    $row['subtotal'] = $price * $row['quantity'];
    $total += $row['subtotal'];
    $items[] = $row;
}

// --- Fetch User Orders ---
$user_orders = mysqli_query($conn,"
SELECT 
    o.order_id,
    o.quantity,
    o.total_price,
    o.status,
    o.cancellation_reason,
    o.order_date,
    p.name AS product_name,
    p.image,
    v.shop_name
FROM orders o
JOIN products p ON o.product_id = p.id
JOIN vendors v ON o.vendor_id = v.id
WHERE o.user_id='$user_id'
ORDER BY o.order_date DESC
");

if(!$user_orders){
    die("Order Query Failed: " . mysqli_error($conn));
}

// --- Cancel Order ---
if(isset($_POST['cancel_order'])){

    $order_id = mysqli_real_escape_string($conn,$_POST['order_id']);
    $reason = mysqli_real_escape_string($conn,$_POST['cancel_reason']);

    if(empty($reason)){
        $_SESSION['cancel_error'] = "Cancellation reason required.";
    }else{

        mysqli_query($conn,"
        UPDATE orders
        SET status='canceled',
        cancellation_reason='$reason'
        WHERE order_id='$order_id'
        AND user_id='$user_id'
        AND status='pending'
        ");

        $_SESSION['cancel_success']="Order canceled successfully.";
    }

    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Food2Save</title>
<style>
body{margin:0;font-family:'Segoe UI',Arial;background:#f5f5f5;}
.checkout-page{max-width:1200px;margin:30px auto;display:grid;grid-template-columns:2.5fr 1.5fr;gap:25px;}
.cart-section,.summary,.payment-box,.my-orders{background:#fff;border-radius:8px;padding:20px;}
.cart-header{font-size:22px;font-weight:600;margin-bottom:15px;}
.cart-item{display:grid;grid-template-columns:120px 1fr 120px;gap:20px;padding:15px 0;border-top:1px solid #eee;}
.cart-item:first-child{border-top:none;}
.cart-item img{width:100%;height:90px;object-fit:cover;border-radius:6px;}
.item-details h4{margin:0;font-size:16px;}
.item-details p{margin:6px 0;font-size:14px;color:#555;}
.right-box{display:flex;flex-direction:column;gap:20px;}
.summary h3,.payment-box h3,.my-orders h3{margin-top:0;border-bottom:1px solid #eee;padding-bottom:10px;}
.row{display:flex;justify-content:space-between;margin:10px 0;font-size:14px;}
.total{font-size:18px;font-weight:700;}
.method{border:1px solid #ddd;padding:12px;border-radius:6px;margin-bottom:10px;cursor:pointer;display:flex;align-items:center;gap:10px;}
.method:hover{border-color:#ff5722;}
.pay-btn{width:100%;margin-top:15px;padding:14px;background:#ff5722;border:none;color:white;font-size:16px;border-radius:6px;cursor:pointer;}
.pay-btn:hover{background:#e64a19;}
.qty-controls{display:flex;align-items:center;gap:5px;margin-top:5px;}
.qty-btn{background:#ddd;border:none;padding:2px 6px;cursor:pointer;}
.remove-btn{background:#dc2626;color:white;border:none;padding:4px 8px;border-radius:4px;cursor:pointer;display:block;margin-top:10px;}
.cancel-form-cart{margin-top:10px;}
.cancel-form-cart textarea{width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;}
.cancel-dialog-btn{background:#666;color:white;padding:5px 10px;border:none;border-radius:4px;cursor:pointer;margin-left:10px;}
.alert{padding:10px;border-radius:6px;margin-bottom:15px;}
.alert.success{background:#d1fae5;color:#065f46;}
.alert.error{background:#fee2e2;color:#991b1b;}
.status-badge{display:inline-block;padding:2px 6px;border-radius:4px;font-size:12px;font-weight:600;}
.status-pending{background:#fef3c7;color:#92400e;}
.status-delivered{background:#d1fae5;color:#065f46;}
.status-canceled{background:#fee2e2;color:#991b1b;}
.status-preparing{
background:#dbeafe;
color:#1e40af;
}
.my-orders .order-item{padding:10px 0;border-bottom:1px solid #eee;}
.my-orders img{width:60px;height:60px;object-fit:cover;border-radius:4px;margin-right:10px;float:left;}
.cancel-form textarea{width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;margin-top:5px;}
.cancel-btn{background:#dc2626;color:white;padding:5px 10px;border:none;border-radius:4px;cursor:pointer;margin-top:5px;}
</style>
</head>
<body>

<?php if(isset($_SESSION['order_success'])): ?>
<div class="alert success"><?=$_SESSION['order_success']?></div>
<?php unset($_SESSION['order_success']); endif; ?>

<?php if(isset($_SESSION['cancel_item_success'])): ?>
<div class="alert success"><?=$_SESSION['cancel_item_success']?></div>
<?php unset($_SESSION['cancel_item_success']); endif; ?>

<?php if(isset($_SESSION['cancel_item_error'])): ?>
<div class="alert error"><?=$_SESSION['cancel_item_error']?></div>
<?php unset($_SESSION['cancel_item_error']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert error"><?=$_SESSION['error']?></div>
<?php unset($_SESSION['error']); endif; ?>
<?php if(isset($_SESSION['order_success'])): ?>
<script>
alert("<?=$_SESSION['order_success']?>");
</script>
<?php unset($_SESSION['order_success']); endif; ?>

<div class="checkout-page">

<!-- LEFT: CART -->
<div class="cart-section">
    <div class="cart-header">Shopping Cart</div>

    <?php if(empty($items)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <?php foreach($items as $item): ?>
        <div class="cart-item">
            <img src="<?=$item['image']?>">
            <div class="item-details">
                <h4><?=$item['name']?></h4>
                <p>Category: <?=$item['category']?></p>
                <p>Price: Rs <?=number_format($item['final_price'],2)?></p>

                <div class="qty-controls">
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?=$item['product_id']?>">
                        <input type="hidden" name="action" id="action-<?=$item['product_id']?>">
                        <button type="submit" name="update_qty" class="qty-btn" onclick="document.getElementById('action-<?=$item['product_id']?>').value='minus'">-</button>
                        <span style="padding:0 8px;font-weight:600;"><?=$item['quantity']?></span>
                        <button type="submit" name="update_qty" class="qty-btn" onclick="document.getElementById('action-<?=$item['product_id']?>').value='plus'">+</button>
                    </form>
                </div>
                <div id="cancel-form-cart-<?=$item['product_id']?>" style="display:none;" class="cancel-form-cart">
                    <form method="post">
                        <textarea name="cancel_reason" placeholder="Reason for cancellation..." required></textarea>
                        <input type="hidden" name="product_id" value="<?=$item['product_id']?>">
                        <button type="submit" name="cancel_item" class="remove-btn">Confirm Cancel</button>
                        <button type="button" class="cancel-dialog-btn" onclick="toggleCancelCart(<?=$item['product_id']?>)">Cancel</button>
                    </form>
                </div>
            </div>

            <div class="item-details">
                <h4>Rs <?=number_format($item['subtotal'],2)?></h4>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- RIGHT: SUMMARY & PAYMENT -->
<div class="right-box">
    <div class="summary">
        <h3>Order Summary</h3>
        <div class="row"><span>Items Total</span><span>Rs <?=number_format($total,2)?></span></div>
        <div class="row"><span>Delivery</span><span>Free</span></div>
        <div class="row total"><span>Grand Total</span><span>Rs <?=number_format($total,2)?></span></div>
    </div>

    <div class="payment-box">
        <h3>Payment Method</h3>
        <form method="post">
            <label class="method"><input type="radio" name="payment" value="card"> 💳 Credit / Debit Card</label>
            <label class="method"><input type="radio" name="payment" value="esewa"> 📱 eSewa</label>
            <label class="method"><input type="radio" name="payment" value="cod" checked> 💵 Cash on Delivery</label>
            <button type="submit" name="pay_now" href="cod_confirm.php" class="pay-btn">Pay Now</button>
        </form>
    </div>
</div>

</div>

<!-- MY ORDERS -->
<div class="my-orders">
<h3>My Orders</h3>

<?php if(mysqli_num_rows($user_orders)>0): ?>

<?php while($order=mysqli_fetch_assoc($user_orders)): ?>

<div class="order-item">

<img src="<?=$order['image']?>">

<strong>Order #<?=$order['order_id']?></strong><br>

Product: <?=$order['product_name']?> <br>

Vendor: <?=$order['shop_name']?> <br>

Qty: <?=$order['quantity']?> <br>

Total: Rs <?=number_format($order['total_price'],2)?> <br>

Date: <?=date('d M Y',strtotime($order['order_date']))?> <br>

<span class="status-badge status-<?=$order['status']?>"><?=$order['status']?></span>

<?php if($order['status']=='pending'): ?>

<button class="cancel-btn" onclick="toggleCancelOrder('<?=$order['order_id']?>')">
Cancel Order
</button>

<div id="cancel-order-<?=$order['order_id']?>" style="display:none;" class="cancel-form">

<form method="post">

<input type="hidden" name="order_id" value="<?=$order['order_id']?>">

<textarea name="cancel_reason" placeholder="Reason for cancellation..." required></textarea>

<button type="submit" name="cancel_order" class="cancel-btn">
Confirm Cancel
</button>

</form>

</div>

<?php endif; ?>

<?php if($order['status']=='canceled' && !empty($order['cancellation_reason'])): ?>

<br><small>Reason: <?=$order['cancellation_reason']?></small>

<?php endif; ?>

</div>

<?php endwhile; ?>

<?php else: ?>

<p>No orders yet.</p>

<?php endif; ?>

</div>
</div>

<script>
function toggleCancelOrder(orderId){
    const form = document.getElementById('cancel-order-'+orderId);
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>

</body>
</html>