<?php
include "../connect.php";
include "../session.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}

$sql= "SELECT o.oid, o.total_price, o.status, o.order_date, u.first_name, u.last_name, u.email, u.address
                  FROM orders o
                  JOIN users u ON o.user_id = u.user_id
                  WHERE o.status = 'delivered'
                  ORDER BY o.oid DESC";
$res_delivered = mysqli_query($conn, $sql);
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Dashboard - Delivery</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../styles.css">
        <link rel="stylesheet" href="../customer/customer.css">
        <link rel="stylesheet" href="admin.css">
    </head>
<body>
    <nav class="navbar">
        <a href="admin.php" class="nav-img">
            <img src="../images/bean_logo.png" class="nav-logo">
            <span>Bean Theory</span>
        </a>
        <ul class="nav-links">
            <li><a href="admin.php">Home</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="delivery.php" class="active">Delivery</a></li>
            <li><a href="users.php" >Users</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
    <main class="menu">
        <h1 class="dashboard-title">Delivered Orders</h1>

        <?php if ($res_delivered && mysqli_num_rows($res_delivered) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Delivery Address</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($res_delivered)): ?>
                        <?php
                            $oid = (int)$row["oid"];
                            $sql_items = "SELECT p.title, ol.quantity
                                          FROM order_line ol
                                          JOIN products p ON ol.pid = p.pid
                                          WHERE ol.oid = $oid";
                            $res_items = mysqli_query($conn, $sql_items);
                            $items_list = array();
                            if ($res_items) {
                                while ($item = mysqli_fetch_assoc($res_items)) {
                                    $items_list[] = $item["title"] . " (x" . $item["quantity"] . ")";
                                }
                            }
                            $items_text = (count($items_list) > 0) ? implode(", ", $items_list) : "No items";
                        ?>
                        <tr>
                            <td>#<?php echo $oid; ?></td>
                            <td><?php echo $row["first_name"] . " " . $row["last_name"]; ?></td>
                            <td><?php echo $row["address"]; ?></td>
                            <td><?php echo $items_text; ?></td>
                            <td>$<?php echo number_format((float)$row["total_price"], 2); ?></td>
                            <td><?php echo ucfirst($row["status"]); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No delivered orders yet.</p>
        <?php endif; ?>
    </main>
    <footer class="footer">
        <div class="footer-img">
            <img src="../images/bean_logo_light.png" class="footer-logo">
            <span>Bean Theory</span>
            <p>Coffee &amp; Science</p>
        </div>
        <div class="footer-links">
            <h3>Links</h3>
            <a href="admin.php">Home</a>
            <a href="orders.php">Orders</a>
            <a href="delivery.php">Delivery</a>
            <a href="users.php">Users</a>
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
