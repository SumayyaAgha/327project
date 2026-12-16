<?php
include "../connect.php";
include "../session.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "manager") {
    header("Location: ../login.php");
    exit();
}

$msg = "";
$product = array(
    "pid" => 0,
    "title" => "",
    "category" => "",
    "description" => "",
    "price" => "",
    "location" => ""
);

if (isset($_POST["product_id"])) {
    $pid = (int)$_POST["product_id"];
    $sql_get = "SELECT p.*, i.location
                FROM products p
                LEFT JOIN images i ON p.pid = i.pid
                WHERE p.pid = $pid";
    $res_prod = mysqli_query($conn, $sql_get);
    if ($res_prod && mysqli_num_rows($res_prod) > 0) {
        $product = mysqli_fetch_assoc($res_prod);
    }
}

if (isset($_POST["update_product"])) {
    $pid = (int)$_POST["product_id"];
    $title = $_POST["product_name"];
    $category = $_POST["category"];
    $description = $_POST["description"];
    $price = (float)$_POST["price"];

    $sql_upd = "UPDATE products
                SET title = '$title', category = '$category', description = '$description',
                    price = $price
                WHERE pid = $pid";

    if (mysqli_query($conn, $sql_upd)) {
        $image_name = basename($_FILES["image"]["name"]);
        if (!empty($image_name) && move_uploaded_file($_FILES["image"]["tmp_name"], "../images/" . $image_name)) {
            $check_img = mysqli_query($conn, "SELECT image_id FROM images WHERE pid = $pid");
            if ($check_img && mysqli_num_rows($check_img) > 0) {
                mysqli_query($conn, "UPDATE images SET location = '$image_name' WHERE pid = $pid");
            } else {
                mysqli_query($conn, "INSERT INTO images (pid, location) VALUES ($pid, '$image_name')");
            }
        }
        header("Location: manager.php");
        exit();
    } else {
        $msg = "Failed to update product.";
    }
}
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Update Product</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../styles.css">
        <link rel="stylesheet" href="../customer/customer.css">
        <link rel="stylesheet" href="manager.css">
    </head>
<body>
    <nav class="navbar">
        <a href="manager.php" class="nav-img">
            <img src="../images/bean_logo.png" class="nav-logo">
            <span>Bean Theory</span>
        </a>
        <ul class="nav-links">
            <li><a href="manager.php" class="active">Products</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="delivery.php">Delivery</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
    <main class="menu">
        <h2 class="category-title">Update product</h2>
        <?php if (!empty($msg)): ?>
            <p><?php echo $msg; ?></p>
        <?php endif; ?>
        <form action="update.php" method="POST" enctype="multipart/form-data" class="product-form">
            <input type="hidden" name="product_id" value="1">
            <label for="product_name">Product name</label>
            <input type="text" name="product_name" value="Americano" required>
            <label for="">Category</label>
            <select id="category" name="category" required>
                <option value="">Choose a category</option>
                <option value="coffee" selected>Coffee</option>
                <option value="tea">Tea drinks</option>
                <option value="non-coffee">Non-coffee</option>
                <option value="smoothies">Smoothies</option>
            </select>
            <label for="">Description</label>
            <textarea id="description" name="description" row="3" required>Rich and bold espresso with hot water.</textarea>
            <label for="">Price ($)</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="3.50" required>
            <label for="">Product image</label>
            <input type="file" id="image" name="image" accept="image/*">
            <div class="form-buttons">
                <button type="submit" name="update_product" class="btn btn-primary">Update</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </main>
    <footer class="footer">
        <div class="footer-img">
            <img src="../images/bean_logo_light.png" class="footer-logo">
            <span>Bean Theory</span>
            <p>Coffee &amp; Science</p>
        </div>
        <div class="footer-links">
            <h3>Links</h3>
            <a href="manager.php">Products</a>
            <a href="orders.php">Orders</a>
            <a href="delivery.php">Delivery</a>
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