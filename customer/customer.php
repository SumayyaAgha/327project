<?php
include "../connect.php";
include "../session.php";

$sql_coffee = "SELECT p.*, i.location
               FROM products p
               LEFT JOIN images i ON p.pid = i.pid
               WHERE p.category = 'coffee'";
$res_coffee = mysqli_query($conn, $sql_coffee);

$sql_tea = "SELECT p.*, i.location
            FROM products p
            LEFT JOIN images i ON p.pid = i.pid
            WHERE p.category = 'tea'";
$res_tea = mysqli_query($conn, $sql_tea);

$sql_non_coffee = "SELECT p.*, i.location
                   FROM products p
                   LEFT JOIN images i ON p.pid = i.pid
                   WHERE p.category = 'non-coffee'";
$res_non_coffee = mysqli_query($conn, $sql_non_coffee);

$sql_smoothies = "SELECT p.*, i.location
                  FROM products p
                  LEFT JOIN images i ON p.pid = i.pid
                  WHERE p.category = 'smoothies'";
$res_smoothies = mysqli_query($conn, $sql_smoothies);
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Home</title>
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
            <li><a href="customer.php" class="active">Home</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
    <main class="menu">
        <h2 class="category-title">Coffee</h2>
        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($res_coffee)): ?>
                <div class="product-card">
                    <img src="../images/<?php echo $row["location"]; ?>" alt="<?php echo $row["title"]; ?>">
                    <div class="product-info">
                        <h3><?php echo $row["title"]; ?></h3>
                        <p class="product-desc"><?php echo $row["description"]; ?></p>
                        <p class="price">$<?php echo $row["price"]; ?></p>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $row["pid"]; ?>">
                            <div class="add-row">
                                <input type="number" name="quantity" value="1" min="1" max="20" class="qty-input">
                                <button type="submit" name="add_to_cart" class="btn btn-primary add-to-cart">Add to cart</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <h2 class="category-title">Tea drinks</h2>
        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($res_tea)): ?>
                <div class="product-card">
                    <img src="../images/<?php echo $row["location"]; ?>" alt="<?php echo $row["title"]; ?>">
                    <div class="product-info">
                        <h3><?php echo $row["title"]; ?></h3>
                        <p class="product-desc"><?php echo $row["description"]; ?></p>
                        <p class="price">$<?php echo $row["price"]; ?></p>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $row["pid"]; ?>">
                            <div class="add-row">
                                <input type="number" name="quantity" value="1" min="1" max="20" class="qty-input">
                                <button type="submit" name="add_to_cart" class="btn btn-primary add-to-cart">Add to cart</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <h2 class="category-title">Non-coffee</h2>
        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($res_non_coffee)): ?>
                <div class="product-card">
                    <img src="../images/<?php echo $row["location"]; ?>" alt="<?php echo $row["title"]; ?>">
                    <div class="product-info">
                        <h3><?php echo $row["title"]; ?></h3>
                        <p class="product-desc"><?php echo $row["description"]; ?></p>
                        <p class="price">$<?php echo $row["price"]; ?></p>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $row["pid"]; ?>">
                            <div class="add-row">
                                <input type="number" name="quantity" value="1" min="1" max="20" class="qty-input">
                                <button type="submit" name="add_to_cart" class="btn btn-primary add-to-cart">Add to cart</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <h2 class="category-title">Smoothies</h2>
        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($res_smoothies)): ?>
                <div class="product-card">
                    <img src="../images/<?php echo $row["location"]; ?>" alt="<?php echo $row["title"]; ?>">
                    <div class="product-info">
                        <h3><?php echo $row["title"]; ?></h3>
                        <p class="product-desc"><?php echo $row["description"]; ?></p>
                        <p class="price">$<?php echo $row["price"]; ?></p>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $row["pid"]; ?>">
                            <div class="add-row">
                                <input type="number" name="quantity" value="1" min="1" max="20" class="qty-input">
                                <button type="submit" name="add_to_cart" class="btn btn-primary add-to-cart">Add to cart</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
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