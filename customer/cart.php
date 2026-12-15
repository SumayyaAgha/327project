<?php
include "../connect.php";
include "../session.php";

$user_id = $_SESSION["user_id"];
function getCartId($conn, $user_id){
    $sql = "SELECT cart_id FROM cart Where user_id = '$user_id' ";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        return $row["cart_id"];
    }
    mysqli_query($conn, "INSERT INTO cart(user_id)  VALUES ('$user_id')"
    return mysqli_insert_id($conn);
}
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Orders</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../styles.css">
        <link rel="stylesheet" href="customer.css">
    </head>
<body>
    <nav class="navbar">
        <a href="customer.php" class="nav-img">
            <img src="../images/bean_logo.png" class="nav-logo">
            <span>Bean Theory</span>
        </a>
        <ul class="nav-links">
            <li><a href="customer.php">Home</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="cart.php" class="active">Cart</a></li>
        </ul>
        <a href="../logot.php" class="nav-logout">Log out</a>
    </nav>

    <footer class="footer">
        <div class="footer-img">
            <img src="../images/bean_logo_light.png" class="footer-logo">
            <span>Bean Theory</span>
            <p>Coffee &amp; Science</p>
        </div>
        <div class="footer-links">
            <h3>Links</h3>
            <a href="customer.php">Home</a>
            <a href="orders.php">Orders</a>
            <a href="cart.php">Cart</a>
            <a href="https://mail.google.com/mail/?view=cm&to=shop@beantheory.com">Contact Us</a>
        </div>
        <div class="footer-social">
            <h3>Follow us</h3>
            <div class="social-icons">
                <a href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
                <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook-f"></i><span>Facebook</span></a>
                <a href="https://x.com/?lang=en"><i class="fa-brands fa-x-twitter"></i><span>X</span></a>
            </div>
        </div>
        <div class="footer-contact">
            <h3>About us</h3>
            <p>Bean Theory is a coffee shop where every cup is brewed with care. We serve fresh coffee, teas, and smoothies in a warm, relaxed place.</p>
        </div>
    </footer>
    <div class="footer-bottom">
            <p>&copy; 2026 Bean Theory. All rights reserved.</p>
    </div>
</body>
</html>