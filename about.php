<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Food2Save</title>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="stylehomeconaboutmenu.css">
<?php include 'theme_style.php'; ?>
</head>
<body class="<?= $_SESSION['theme'] ?? 'light' ?>">
    <!-- <header>
        <h1>Food2Save</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </nav>
    </header> -->
    <?php include 'navbar.php'; ?>
    
    <main>
        <section class="hero">
            <h2>Welcome to Kuzin!</h2>
            <p>Your go-to platform for reducing food waste and saving money.</p>
            <button class="cta-btn">Get Started</button>
        </section>
    </main>
    <div name="about">
        <h2>About Kuzin</h2>
        <p>Kuzin is a platform that connects food producers with food consumers, promoting sustainable practices and reducing food waste. Our mission is to create a fair and equitable marketplace for food.</p>
        <h3>Our Team</h3>
      <section>
    <h2>Members</h2>
    <div class="members-container">
        <div class="menu-card" id="member-1">
            <img src="images (4).jpg" alt="person1" style="height:150px">
            <h4>Jennie</h4>
            <p>Lorem ipsum dolor sit amet nctio neque ipsais quas vel aliquid, mollitia aute</p>
        </div>
        <div class="menu-card" id="member-2">
            <img src="images (3).jpg" alt="person2" style="height:130px; width:130px;">
            <h3>Deepika</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipis error earu jb fuk fuk umum exdi nulla.</p>
        </div>
        <div class="menu-card" id="member-3">
            <img src="person1.jpg" alt="person3" style="height:150px">
            <h3>Kumi</h3>
            <p>Lorem, ipsum nostrum provident architecto, harum voluptas amet dolores qui fugit minus?</p>
        </div>
    </div>
</section>

    </div>

    <footer>
        <p>&copy; 2024 Kuzin | All rights reserved.</p>
    </footer>
</body>
</html>
