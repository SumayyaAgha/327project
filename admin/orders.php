<?php
include "../connect.php";
include "../session.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}
$msg = "";
if (isset($_POST["decision"])) {
    $oid = (int)$_POST["oid"];
    $decision = $_POST["decision"];

    if ($decision == "accept") {
        $sql = "UPDATE orders SET status = 'accepted' WHERE oid = $oid";
        if (mysqli_query($conn, $sql)) {
            header("Location: orders.php");
            exit();
        } else {
            $msg = "Failed to accept order.";
        }
    } elseif ($decision == "reject") {
        $sql = "UPDATE orders SET status = 'rejected' WHERE oid = $oid";
        if (mysqli_query($conn, $sql)) {
            header("Location: orders.php");
            exit();
        } else {
            $msg = "Failed to reject order.";
        }
    }
}
if (isset($_POST["update_status"])) {
    $oid = (int)$_POST["oid"];
    $new_status = $_POST["new_status"];
    $allowed_statuses = array("accepted", "shipped", "delivered");

    if (in_array($new_status, $allowed_statuses)) {
        $sql = "UPDATE orders SET status = '$new_status' WHERE oid = $oid";
        if (mysqli_query($conn, $sql)) {
            header("Location: orders.php");
            exit();
        } else {
            $msg = "Failed to update order status.";
        }
    }
}
$sql = "SELECT o.oid, o.user_id, o.total_price, o.status, o.order_date, u.first_name, u.last_name, u.email, u.address
               FROM orders o
               JOIN users u ON o.user_id = u.user_id
               ORDER BY o.oid DESC";
$res_orders = mysqli_query($conn, $sql);
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Dashboard - Orders</title>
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
            <li><a href="orders.php" class="active">Orders</a></li>
            <li><a href="delivery.php">Delivery</a></li>
            <li><a href="users.php" >Users</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
    <main class="menu">
        <h1 class="dashboard-title">Manage Orders</h1>

        <?php if (!empty($msg)): ?>
            <p><?php echo $msg; ?></p>
        <?php endif; ?>

        <?php if ($res_orders && mysqli_num_rows($res_orders) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($res_orders)): ?>
                        <?php
                            $oid = (int)$order["oid"];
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
                            <td><?php echo $order["first_name"] . " " . $order["last_name"]; ?></td>
                            <td><?php echo $order["address"]; ?></td>
                            <td><?php echo $items_text; ?></td>
                            <td>$<?php echo number_format((float)$order["total_price"], 2); ?></td>
                            <td><?php echo ucfirst($order["status"]); ?></td>
                            <td>
                                <?php if ($order["status"] == "pending"): ?>
                                    <form method="POST" action="orders.php" class="inline-form">
                                        <input type="hidden" name="oid" value="<?php echo $oid; ?>">
                                        <button type="submit" name="decision" value="accept">Accept</button>
                                        <button type="submit" name="decision" value="reject">Reject</button>
                                    </form>
                                <?php elseif ($order["status"] == "accepted" || $order["status"] == "shipped" || $order["status"] == "delivered"): ?>
                                    <form method="POST" action="orders.php" class="inline-form">
                                        <input type="hidden" name="oid" value="<?php echo $oid; ?>">
                                        <select name="new_status">
                                            <option value="accepted" <?php if ($order["status"] == "accepted") echo "selected"; ?>>Accepted</option>
                                            <option value="shipped" <?php if ($order["status"] == "shipped") echo "selected"; ?>>Shipped</option>
                                            <option value="delivered" <?php if ($order["status"] == "delivered") echo "selected"; ?>>Delivered</option>
                                        </select>
                                        <button type="submit" name="update_status">Save</button>
                                    </form>
                                <?php else: ?>
                                    <span>Rejected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No orders found yet.</p>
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
