<?php
session_start();
$conn = mysqli_connect("localhost","root","","food2save");
if(!$conn) die("DB Error");

if(!isset($_SESSION['cart'], $_SESSION['order_id'], $_SESSION['user_id'])){
    die("Invalid payment session");
}

$order_id = $_SESSION['order_id'];
$user_id  = $_SESSION['user_id'];

foreach($_SESSION['cart'] as $pid => $qty){
    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$pid"));
    if($p){
        mysqli_query($conn,"
            INSERT INTO orders (order_id,user_id,product_id,price,quantity,order_date)
            VALUES ('$order_id','$user_id','$pid','{$p['price']}','$qty',NOW())
        ");

        mysqli_query($conn,"
            UPDATE products SET quantity = quantity - $qty WHERE id=$pid
        ");
    }
}

unset($_SESSION['cart']);

header("Location: order_success.php?order_id=$order_id");
exit;
