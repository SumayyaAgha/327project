<?php
include "../connect.php";
include "../session.php";
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}
$msg = "";
if (isset($_POST["update_role"])) {
    $uid = $_POST["user_id"];
    $role = $_POST["role"];
    $allowed_roles = array("customer", "manager", "admin");

    if (in_array($role, $allowed_roles)) {
        $sql = "UPDATE users SET role = '$role' WHERE user_id = $uid";
        if (mysqli_query($conn, $sql)) {
            header("Location: users.php");
            exit();
        } else {
            $msg = "Failed to update user role.";
        }
    } else {
        $msg = "Invalid role selected.";
    }
}
if (isset($_POST["delete_user"])) {
    $uid = $_POST["user_id"];
    $current_admin_id = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : 0;

    if ($uid == $current_admin_id) {
        $msg = "You cannot delete your own account while logged in.";
    } else {
        try {
            $sql = "DELETE FROM users WHERE user_id = $uid";
            if (mysqli_query($conn, $sql)) {
                header("Location: users.php");
                exit();
            } else {
                $msg = "Failed to delete user.";
            }
        } catch (mysqli_sql_exception $e) {
            $msg = "Cannot delete this user because they have related records (such as orders).";
        }
    }
}
$sql = "SELECT user_id, first_name, last_name, email, address, role
              FROM users
              ORDER BY user_id ASC";
$res_users = mysqli_query($conn, $sql);
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Dashboard - Users</title>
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
            <li><a href="delivery.php">Delivery</a></li>
            <li><a href="users.php" class="active">Users</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
    <main class="menu">
        <h1 class="dashboard-title">Manage Users</h1>

        <?php if (!empty($msg)): ?>
            <p><?php echo $msg; ?></p>
        <?php endif; ?>

        <?php if ($res_users && mysqli_num_rows($res_users) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Current Role</th>
                        <th>Change Role</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = mysqli_fetch_assoc($res_users)): ?>
                        <?php $uid = (int)$u["user_id"]; ?>
                        <tr>
                            <td>#<?php echo $uid; ?></td>
                            <td><?php echo $u["first_name"] . " " . $u["last_name"]; ?></td>
                            <td><?php echo $u["email"]; ?></td>
                            <td><?php echo $u["address"]; ?></td>
                            <td><?php echo ucfirst($u["role"]); ?></td>
                            <td>
                                <form method="POST" action="users.php" class="inline-form">
                                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                    <select name="role">
                                        <option value="customer" <?php if ($u["role"] == "customer") echo "selected"; ?>>Customer</option>
                                        <option value="manager" <?php if ($u["role"] == "manager") echo "selected"; ?>>Manager</option>
                                        <option value="admin" <?php if ($u["role"] == "admin") echo "selected"; ?>>Admin</option>
                                    </select>
                                    <button type="submit" name="update_role">Save</button>
                                </form>
                            </td>
                            <td>
                                <?php if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $uid): ?>
                                    <span>Current user</span>
                                <?php else: ?>
                                    <form method="POST" action="users.php" class="inline-form">
                                        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                        <button type="submit" name="delete_user">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No users found.</p>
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
