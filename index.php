<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuzin - E-Commerce</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="footer.css">

   
</head>
<body>

    <!-- Header -->
    <!-- <header class="header">
        <div class="logo"> 
            <h1>Kuzin</h1>
        </div>
        <nav>
            <ul class="navbar">
                <li><a href="home.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="menu.php">Menu</a></li>
            </ul>
        </nav>
        <button class="signup-btn" ><a href="signuppage.php">Signup</a></button>
        <button class="login-btn" ><a href="loginpage.php">Login</a></button>
    </header> -->
 
    <!-- importing navibar from navibar.php -->
    <?php include 'navbar.php'; ?>

    <!-- Hero Section with Image Slider -->
    <section class="hero" id="home">
        <div class="hero-slider" id="hero-slider">
            <!-- Hero Slides (Images of food) -->
            <div class="hero-slide">
                <img src="bannerimage (1).jpg" alt="Delicious Food 1">
            </div>
            <div class="hero-slide">
                <img src="bannerimage (2).jpg" alt="Delicious Food 2">
            </div>
            <div class="hero-slide">
                <img src="bannerimage (3).jpg" alt="Delicious Food 3">
            </div>
        </div>
        <div class="inside">
        <div class="hero-content">
            <h1>Welcome to Kuzin</h1>
            <h2 >Food Reduction System</h2>
            <p>Delicious food at unbeatable prices. Start saving today!</p>

            <button class="cta-btn" ><a href="loginpage.php" style="text-decoration: none; color:black;">Shop Now</a></button>
        </div></div>
</section>

    <!-- Main Section -->

    <main class="main-section">
        <section class="intro">
            <h2>Welcome to Kuzin</h2>
            <p>At Kuzin, we believe in a world where every meal counts and no food goes to waste. Our mission is to bridge the gap between excess food and those in need, fostering sustainability and compassion across communities. Together, 
                we can make a difference, one plate at a time.</p>
        </section>
        <section class="content">
            <h3>Our Mission</h3>
           
            <ul>
                <li>Reduce Food Wastage:By redirecting surplus food, we minimize waste and its environmental impact.</li>
                <li>Fight Hunger:Ensure that no one in our community goes to bed hungry.</li>
                <li>Promote Sustainability: Encourage mindful consumption and responsible food practices.</li>
            </ul>
            <img src="im (2).jpg" alt="image" style="height:400px; width: 400; display:flex;">
        </section>
        <section class="content">
            <h3>How Kuzin Works</h3>
            
            <p>Step 1: Sign Up
Join our platform as a food donor. Whether you're a restaurant, supermarket, or individual, your contributions matter.<br>
Step 2: List Excess Food
Easily upload details of your surplus food using our intuitive interface.<br>
Step 3: Quick Pickup
Our partnered volunteers and organizations ensure prompt collection and delivery of food to those in need.</p>
<img src="im.jpg" alt="image" style="height:400px; width: 400; display:flex;">
        </section>
<section class="intro">
 <h3>About Us</h3>
    <p>Kuzin is a revolutionary platform committed to reducing food wastage by redistributing surplus food to those who need it most. Whether you havde  a restaurant, grocery store, or household, we provide an easy and efficient way to donate excess food, ensuring it ends up on tables, not in landfills.
Our platform connects donors with trusted food banks, shelters, and community groups, creating a network of care and sustainability. Since our inception, we have worked tirelessly to tackle the pressing issue of food wastage while supporting the fight against hunger.
</p>
        </section>
    </main>

    <!-- Footer -->
    <!-- <footer class="footer">
        <h4>Contact Us</h4>
        <p>Email: Kuzin@gmail.org</p>
        <p>Phone: 9865987445</p>
        <p>Address: 123 building 1/2 , new Road , kathmandu,Nepal</p>
        <p>&copy; 2024 Kuzin. All Rights Reserved.</p>
    </footer> -->
    <?php include 'footer.php'; ?>

    <script src="script.js"></script>
     <script src="indexscript.js"></script>
<style>
    .main-section {
        background-color:white;
        color:black;
    }
    </style>

</body>
</html>
