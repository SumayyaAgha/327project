<?php
include "../connect.php";
include "../session.php";

$user_id = $_SESSION["user_id"];
function getItems($conn, $oid){
    $rows = [];
    $sql = "SELECT order_line.quantity, products.title
            From order_line
            JOIN products ON products.pid = order_line.pid
            WHERE order_line.oid = '$oid' ";
    $results = mysqli_query($conn, $sql);
    if(mysqli_num_rows($results) >= 1){
        while($row = mysqli_fetch_assoc($results)){
            $rows[] = $row;
        }
    }
    return $rows;
}
function getOrders($conn, $user_id){
    $rows = [];
    $sql ="SELECT * FROM orders where user_id = '$user_id' ";

    $results = mysqli_query($conn, $sql);
    if(mysqli_num_rows($results) >= 1){
        while($row = mysqli_fetch_assoc($results)){
            $rows[] = $row;
        }
    }
    return $rows;
}
$orders  = getOrders($conn, $user_id);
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
            <li><a href="orders.php" class="active">Orders</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
    <main class="menu">
        <h2 class="category-title">My orders</h2>
        <div class="table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Items</th>
                        <th>Date ordered</th>
                        <th>Total price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td><?php echo $order["oid"]; ?></td>
                        <td><?php $items = getItems($conn, $order["oid"]);
                                  foreach($items as $item){
                                    echo $item["quantity"] ."x". $item["title"] . "<br>";
                                   }?></td>
                        <td><?php echo $order["order_date"]; ?></td>
                        <td><?php echo $order["total_price"]; ?></td>
                        <td><span class="status <?php echo $order["status"]; ?>"><?php echo $order["status"]; ?></span> </td>
                    </tr>
                    <?php endforeach; ?>
                <tbody>
            </table>
        </div>
    </main>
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