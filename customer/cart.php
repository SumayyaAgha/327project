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
    mysqli_query($conn, "INSERT INTO cart(user_id)  VALUES ('$user_id')");
    return mysqli_insert_id($conn);
}
function getCartItems($conn, $cart_id){
    $rows = [];
    $sql = "SELECT cart_line.cart_lineID, cart_line.pid, cart_line.quantity,
                   products.title, products.price
            FROM cart_line
            JOIN products ON products.pid = cart_line.pid
            WHERE cart_line.cart_id = '$cart_id'";
    $results = mysqli_query($conn, $sql);
    if(mysqli_num_rows($results) >= 1){
        while($row = mysqli_fetch_assoc($results)){
            $rows[] = $row;
        }
    }
    return $rows;
}
$cart_id = getCartID($conn, $user_id);

if(isset($_POST["add_to_cart"])){
    $pid = $_POST["product_id"];
    $quantity = $_POST["quantity"];
    $sql = "SELECT *FROM cart_line WHERE cart_id = '$cart_id' AND pid ='$pid'  ";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) ==1){
        $sql = "UPDATE cart_line SET quantity = quantity + $quantity
                WHERE cart_id = '$cart_id' AND pid = '$pid' ";
    }
    else{
        $sql = "INSERT INTO cart_line(cart_id, pid, quantity)
                VALUES ('$cart_id', '$pid', '$quantity' )";
    }
    mysqli_query($conn, $sql);
    header("Location: cart.php");
    exit();
}
if(isset($_POST["remove"])){
    $line_id = $_POST["cart_lineID"];
    $sql = "DELETE FROM cart_line WHERE cart_lineID = '$line_id' AND cart_id = '$cart_id' ";

    mysqli_query($conn, $sql);
    header("Location: cart.php");
    exit();
}
if(isset($_POST["cancel"])){
    $sql = "DELETE FROM cart_line WHERE cart_id = '$cart_id' ";
    mysqli_query($conn, $sql);
    header("Location: customer.php");
    exit();
}
if (isset($_POST["confirm"])){
    $items = getCartItems($conn, $cart_id);
    if (count($items) > 0){
        $total = 0;
        foreach($items as $item){
            $total += $item["price"] * $item["quantity"];
        }
        $sql = "INSERT INTO orders(user_id, total_price, status)
                VALUES ('$user_id', '$total', 'pending')";
        mysqli_query($conn, $sql);
        $oid = mysqli_insert_id($conn);
        foreach($items as $item){
            $pid = $items["pid"];
            $quantity = $item["quantity"];
            $sql = "INSERT INTO order_line(oid, pid, quantity)
                    VALUES ('$oid', '$pid', '$quantity')";
            mysqli_query($conn, $sql);
        }
        $sql = "DELETE FROM cart_line WHERE cart_id = '$cart_id'";
        mysqli_query($conn,$sql);
        header("Location: orders.php");
        exit();
    }
}
$items = getCartItems($conn, $cart_id);
$total = 0;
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
    <main class="menu">
        <h2 class="category-title">My cart</h2>
    <?php if (count($items) > 0): ?>
        <div class="table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($items as $item): ?>
                    <?php $line_total = $item["price"] * $item["quantity"]; ?>
                    <?php $total += $line_total; ?>
                    <tr>
                        <td><?php echo $item["title"]; ?></td>
                        <td>$<?php echo number_format($item["price"], 2); ?></td>
                        <td><?php echo $item["quantity"]; ?></td>
                        <td>$<?php echo number_format($line_total, 2); ?></td>
                        <td>
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="cart_lineID" value="<?php echo $item["cart_lineID"]; ?>">
                                <button type="submit" name="remove" class="btn btn-secondary remove-btn">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="cart-total">Total: $<?php echo number_format($total, 2); ?></p>
        <form method="POST" action="cart.php" class="cart-actions">
            <button type="submit" name="confirm" class="btn btn-primary">Confirm order</button>
            <button type="submit" name="cancel" class="btn btn-secondary">Cancel</button>
        </form>
    <?php else: ?>
        <p class="cart-empty">Your cart is empty. <a href="customer.php">Go back yo home and check menu</a></p>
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