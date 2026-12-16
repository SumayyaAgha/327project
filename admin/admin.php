<?php
include "../connect.php";
include "../session.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}
$res_products = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$row_products = mysqli_fetch_assoc($res_products);
$total_products = $row_products["total"];
$res_orders = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$total_orders = mysqli_fetch_assoc($res_orders)["total"];
$res_profit = mysqli_query($conn, "SELECT COALESCE(SUM(total_price), 0) AS profit FROM orders WHERE status != 'rejected'");
$total_profit = mysqli_fetch_assoc($res_profit)["profit"];
$res_customers = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'");
$total_customers = mysqli_fetch_assoc($res_customers)["total"];
$months = array();
$sql_months = "SELECT DATE_FORMAT(order_date, '%b %Y') AS label, COALESCE(SUM(total_price), 0) AS amount
               FROM orders
               WHERE status != 'rejected'
               GROUP BY DATE_FORMAT(order_date, '%Y-%m'), label
               ORDER BY DATE_FORMAT(order_date, '%Y-%m') ASC
               LIMIT 6";
$res_months = mysqli_query($conn, $sql_months);
$max_month_profit = 0;
if ($res_months && mysqli_num_rows($res_months) > 0) {
    while ($row = mysqli_fetch_assoc($res_months)) {
        $months[] = $row;
        if ((float)$row["amount"] > $max_month_profit) {
            $max_month_profit = (float)$row["amount"];
        }
    }
}
$statuses = array("pending", "accepted", "rejected", "shipped", "delivered");
$status_rows = array();
$max_status_count = 0;
foreach ($statuses as $st) {
    $res_st = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM orders WHERE status = '$st'");
    $cnt = (int)mysqli_fetch_assoc($res_st)["cnt"];
    $status_rows[] = array("status" => $st, "cnt" => $cnt);
    if ($cnt > $max_status_count) {
        $max_status_count = $cnt;
    }
}
$best_products = array();
$sql_best = "SELECT p.title, COALESCE(SUM(ol.quantity), 0) AS units_sold
             FROM products p
             LEFT JOIN order_line ol ON p.pid = ol.pid
             LEFT JOIN orders o ON ol.oid = o.oid AND o.status != 'rejected'
             GROUP BY p.pid, p.title
             ORDER BY units_sold DESC
             LIMIT 5";
$res_best = mysqli_query($conn, $sql_best);
$max_units = 0;
if ($res_best && mysqli_num_rows($res_best) > 0) {
    while ($row = mysqli_fetch_assoc($res_best)) {
        $best_products[] = $row;
        if ((int)$row["units_sold"] > $max_units) {
            $max_units = (int)$row["units_sold"];
        }
    }
}
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Dashboard</title>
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
            <li><a href="admin.php" class="active">Home</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="delivery.php">Delivery</a></li>
            <li><a href="users.php">Users</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
    <main class="menu">
        <h1 class="dashboard-title">Admin Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-label">Total products</p>
                <p class="stat-value"><?php echo $total_products; ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Number of orders</p>
                <p class="stat-value"><?php echo $total_orders; ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Total profit</p>
                <p class="stat-value">$<?php echo number_format((float)$total_profit, 2); ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Customers</p>
                <p class="stat-value"><?php echo $total_customers; ?></p>
            </div>
        </div>
    <div class="charts-grid">
    <div class="chart-card">
        <h3>Profit per month</h3>
        <?php if (count($months) > 0): ?>
            <?php foreach ($months as $m): ?>
                <?php
                    $val = (float)$m["amount"];
                    $pct = ($max_month_profit > 0) ? ($val / $max_month_profit) * 100 : 0;
                ?>
                <div class="bar-row">
                    <span class="bar-label"><?php echo $m["label"]; ?></span>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: <?php echo $pct; ?>%;"></div>
                    </div>
                    <span class="bar-value">$<?php echo number_format($val, 2); ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No order data yet.</p>
        <?php endif; ?>
    </div>

    <div class="chart-card">
        <h3>Orders by status</h3>
        <?php foreach ($status_rows as $s): ?>
            <?php
                $cnt = $s["cnt"];
                $pct = ($max_status_count > 0) ? ($cnt / $max_status_count) * 100 : 0;
            ?>
            <div class="bar-row">
                <span class="bar-label"><?php echo ucfirst($s["status"]); ?></span>
                <div class="bar-track">
                    <div class="bar-fill" style="width: <?php echo $pct; ?>%;"></div>
                </div>
                <span class="bar-value"><?php echo $cnt; ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="chart-card full">
        <h3>Best-selling products</h3>
        <?php foreach ($best_products as $bp): ?>
            <?php
                $units = $bp["units_sold"];
                $pct = ($max_units > 0) ? ($units / $max_units) * 100 : 0;
            ?>
            <div class="bar-row">
                <span class="bar-label"><?php echo $bp["title"]; ?></span>
                <div class="bar-track">
                    <div class="bar-fill" style="width: <?php echo $pct; ?>%;"></div>
                </div>
                <span class="bar-value"><?php echo $units; ?></span>
            </div>
        <?php endforeach; ?>
    </div>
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