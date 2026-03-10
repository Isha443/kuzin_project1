<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login -Kuzin</title>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="loginstyle.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
</head>
<body>
    <!-- <header class="header">
        <div class="logo">
            <h1>Food2Save</h1>
        </div>
        <nav>
            <ul class="navbar">
                <li><a href="index.php">Back</a></li>
                <li><a href="signuppage.php">Sign Up</a></li>
            </ul>
        </nav>
    </header> -->
    <?php include 'navbar.php'; ?>
    
    <section class="auth-form">
        <div class="hero-left">
            <img src="im (3).jpg" alt="image" name="hero-image" style="height:500px; width:500px;">
        </div>
        <div class="form-container">
            <h2>Login</h2>
            <form action="login.php" method="POST">
                <div class="input-group">
                    <label for="email"><i class="glyphicon glyphicon-envelope"></i>Email</label>
                    <input type="email" name="email" id="email" placeholder="Enter your email" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="cta-btn">Login</button>
                <p class="signup-link">Don't have an account? <a href="signuppage.php">Sign up</a></p>
            </form>
        </div>
    </section>
<?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>
