<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

$profile_pic = '';
$first_letter = '';

if(isset($_SESSION['email'])){
    $conn = mysqli_connect("localhost","root","","food2save");
    $email = $_SESSION['email'];

    $user = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT profile_pic FROM users WHERE email='$email'"
    ));

    if(!empty($user['profile_pic'])){
        $profile_pic = $user['profile_pic'];
    } else {
        $first_letter = strtoupper(substr($_SESSION['email'],0,1));
    }
}
?>

<header class="header">

    <!-- LOGO -->
    <div class="logo">
        <h1>Kuzin</h1>
    </div>

    <!-- NAV LINKS -->
    <nav>
        <ul class="navbar">

            <?php if ($current_page === 'loginpage.php'): ?>
                <li><a href="index.php">Home</a></li>
            <?php elseif ($current_page !== 'homepage.php'): ?>
                <li><a href="homepage.php">Home</a></li>
            <?php endif; ?>

            <?php if ($current_page !== 'about.php'): ?>
                <li><a href="about.php">About</a></li>
            <?php endif; ?>

            <?php if ($current_page !== 'menu.php'): ?>
                <li><a href="menu.php">Menu</a></li>
            <?php endif; ?>

            <?php if ($current_page !== 'contact.php'): ?>
                <li><a href="contact.php">Contact</a></li>
            <?php endif; ?>

        </ul>
    </nav>

    <!-- RIGHT BUTTONS -->
    <div class="nav-buttons">

        <?php if (isset($_SESSION['email'])): ?>

            <!-- CART -->
            <a href="cart.php" class="cart-link">
                🛒 Cart
                <?php if (!empty($_SESSION['cart'])): ?>
                    <span class="cart-count">
                        <?= array_sum($_SESSION['cart']); ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- PROFILE DROPDOWN -->
            <div class="profile-dropdown">

                <div class="profile-icon">
                    <?php if(!empty($profile_pic)): ?>
                        <img src="<?= $profile_pic ?>" alt="Profile">
                    <?php else: ?>
                        <span class="profile-letter"><?= $first_letter ?></span>
                    <?php endif; ?>
                </div>

                <div class="dropdown-menu">

                    <?php if ($_SESSION['role'] === 'vendor'): ?>
                        <a href="vendordashboard.php">My Dashboard</a>
                    <?php elseif ($_SESSION['role'] === 'admin'): ?>
                        <a href="dashboard.php">Admin Panel</a>
                    <?php else: ?>
                        <a href="userdashboard.php">My Dashboard</a>
                        <a href="orders.php">My Orders</a>
                    <?php endif; ?>

                    <a href="userprofile.php">Profile Settings</a>
                    <a href="theme.php">🎨 Change Theme</a>
                    <a href="logout.php" class="logout-link">Logout</a>
                </div>

            </div>

        <?php else: ?>

            <?php if ($current_page !== 'signuppage.php'): ?>
                <button class="signup-btn">
                    <a href="signuppage.php">Signup</a>
                </button>
            <?php endif; ?>

            <?php if ($current_page !== 'loginpage.php'): ?>
                <button class="login-btn">
                    <a href="loginpage.php">Login</a>
                </button>
            <?php endif; ?>

        <?php endif; ?>

    </div>

</header>

<style>

/* CART BADGE */
.cart-link{
    position:relative;
}

.cart-count{
    position:absolute;
    top:-6px;
    right:-10px;
    background:#e53935;
    color:white;
    font-size:12px;
    padding:2px 6px;
    border-radius:50%;
}

/* PROFILE DROPDOWN */
.profile-dropdown{
    position:relative;
    display:inline-block;
    margin-left:15px;
}

.profile-icon{
    width:40px;
    height:40px;
    border-radius:50%;
    overflow:hidden;
    cursor:pointer;
    background:#f1f1f1;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
    font-size:16px;
}

.profile-icon img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.profile-letter{
    color:#333;
}

.dropdown-menu{
    position:absolute;
    top:100%;
    right:0;
    margin-top:8px;
    background:white;
    min-width:200px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,.15);
    display:none;
    flex-direction:column;
    z-index:9999;
}

.dropdown-menu a{
    padding:12px 15px;
    text-decoration:none;
    color:#333;
    transition:0.2s;
}

.dropdown-menu a:hover{
    background:#f5f5f5;
}

.logout-link{
    color:#e53935;
}

.profile-dropdown:hover .dropdown-menu{
    display:flex;
}

</style>