<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Food2Save</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #111;
            color: #fff;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #000;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            border-bottom: 2px solid #fff;
        }

        header h1 {
            margin: 0;
            font-size: 2rem;
        }

        nav ul {
            list-style: none;
            margin-top: 10px;
            padding: 0;
        }

        nav ul li {
            display: inline;
            margin-right: 20px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 1rem;
        }

        nav ul li a:hover {
            text-decoration: underline;
        }

        main {
            padding: 20px;
        }

        h2 {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #000;
            color: #fff;
        }

        table th, table td {
            border: 1px solid #fff;
            padding: 10px;
            text-align: center;
        }

        table th {
            background-color: #222;
        }

        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 1.3rem;
            font-weight: bold;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }

        .empty {
            text-align: center;
            color: #aaa;
            margin-top: 30px;
            font-size: 1.2rem;
        }

        .btn {
            display: inline-block;
            background: #fff;
            color: #000;
            padding: 10px 15px;
            margin-top: 15px;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #444;
            color: #fff;
        }

        footer {
            background-color: #000;
            color: white;
            padding: 20px 0;
            text-align: center;
            border-top: 2px solid #fff;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Your Cart</h1>
        <nav>
            <ul>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="homepage.php">Home</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Cart Items</h2>

        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) { ?>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
                <?php 
                $total = 0;
                foreach($_SESSION['cart'] as $item) { 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo $item['price']; ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo $subtotal; ?></td>
                </tr>
                <?php } ?>
            </table>

            <p class="total">Total: <?php echo $total; ?></p>
            <div style="text-align:center;">
                <a class="btn" href="checkout.php">Proceed to Checkout</a>
                <a class="btn" href="clear_cart.php">Clear Cart</a>
            </div>
        <?php } else { ?>
            <p class="empty">Your cart is empty.</p>
        <?php } ?>
    </main>

    <footer>
        <p>&copy; 2024 Food2Save | All rights reserved.</p>
    </footer>
</body>
</html>
