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
                <p class="stat-value">16</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Number of orders</p>
                <p class="stat-value">128</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Total profit</p>
                <p class="stat-value">$1,840</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Customers</p>
                <p class="stat-value">42</p>
            </div>
        </div>
        <div class="charts-grid">
            <div class="chart-card">
                <h3>Profit per month</h3>
                <div class="chart-box"><canvas id="profitChart"></canvas></div>
            </div>
            <div class="chart-card">
                <h3>Orders by status</h3>
                <div class="chart-box"><canvas id="statusChart"></canvas></div>
            </div>
            <div class="chart-card full">
                <h3>Best-selling products</h3>
                <div class="chart-box"><canvas id="bestChart"></canvas></div>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js"></script>
<script>
    new Chart(document.getElementById('profitChart'), {
        type: 'line',
        data: {
            labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Profit ($)',
                data: [210, 280, 340, 300, 410, 300],
                borderColor: '#C8773A',
                backgroundColor: 'rgba(200, 119, 58, 0.15)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Accepted', 'Shipped', 'Delivered'],
            datasets: [{
                data: [12, 18, 9, 89],
                backgroundColor: ['#D9A441', '#5B86B0', '#8A6BB0', '#5E9A55']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('bestChart'), {
        type: 'bar',
        data: {
            labels: ['Latte', 'Americano', 'Iced Mocha', 'Matcha Latte', 'Mango Smoothie'],
            datasets: [{
                label: 'Units sold',
                data: [64, 52, 47, 39, 31],
                backgroundColor: '#C8773A'
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
</script>
</body>
</html>