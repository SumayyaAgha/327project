<?php
include "connect.php";
$msg = "";
if(isset($_POST["submit"])){
    $form_email = $_POST["email"];
    $form_pass = $_POST["password"];
    $sql = "SELECT * FROM users Where email = '$form_email' ";
    if($result = mysqli_query($conn, $sql)){
        if($result != Null){
            $user = mysqli_fetch_assoc($result);
            if(password_verify($form_pass, $user["password"] )){
                session_start();
                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["first_name"] = $user["first_name"];
                $_SESSION["last_name"] = $user["last_name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];
                $_SESSION["loggedin"] = true;

                if($user["role"] == "admin"){
                    header("Location: admin/admin.php");
                }
                elseif($user["role"] == "manager"){
                    header("Location: manager/manager.php");
                }
                else{
                    header("Location: customer/customer.php");
                }
                exit();
            }
            else{
                $msg = "Password is incorrect.";
            }
        }
        else{
            $msg = "User not found.";
        }
    }
    else{
        $msg = "SQL failuer.";
    }

}
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Bean Theory - Login</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css">
    </head>
<body>
    <img src="images/bean_logo.png" alt="shop-logo">
    <h1>BEAN THEORY</h1>
    <div class="sub-title">
        <span> COFFEE &amp; SCIENCE </span>
    </div>
    <form action="login.php" method="POST" class="login-form">
    <label for="email">Email</label>
    <input type="email" name="email" required>
    <label for="password">Password</label>
    <input type="password" name="password" required>
    <a href="forgot-password.php" class="forgot">Forgot password?</a>
    <div class="form-buttons">
        <button type="submit" name ="submit" class="btn btn-primary">Log in</button>
        <a href="sign-up.php" class="btn btn-secondary">Sign up</a>
    </div>
    </form>
    <?php if(isset($msg)): ?>
        <p><?php echo $msg; ?> </p>
    <?php endif; ?>
</body>
</html>
