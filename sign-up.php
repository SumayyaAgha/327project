<?php
include "connect.php";
$msg="";
if(isset($_POST["submit"])){
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $address = $_POST["address"];

    if($password == $confirm_password){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users(first_name, last_name, email, password, address, role) Values 
        ('$first_name', '$last_name', '$email', '$hash', '$address', 'customer')";
        if(mysqli_query($conn, $sql)){
            header("Location: login.php");
            exit();
        }
        else{
            $msg = "Sign up failed...";
        }
    }
    else{
        $msg = "Passwords are not matching";
    }
}

?>

<!DOCTYPE HTML>
<html>
    <head>
        <title>Bean Theory - Sign-up</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css">
    </head>
<body>
    <img src="images/bean_logo.png" alt="shopLogo">
    <h1>BEAN THEORY</h1>
    <div class="sub-title">
        <span> COFFEE &amp; SCIENCE </span>
    </div>
    <form action="sign-up.php" method="POST" class="signup-form">
        <div class="name-row">
            <div class="field">
                <label for="">First name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="field">
                <label for="">Last name</label>
                <input type="text" name="last_name" required>
            </div>
        </div>
        <label for="">Email</label>
        <input type="email" name="email" required>
        <label for="">Password</label>
        <input type="password" name="password" required>
        <label for="">Confirm password*</label>
        <input type="password" name="confirm_password" required>
        <label for="">Address</label>
        <input type="text" name="address" required>
        <div class="form-buttons">
            <button type="submit" name ="submit" class="btn btn-primary">Sign up</button>
            <a href="login.php" class="btn btn-secondary">Log in</a>
        </div>
    </form>
    <?php if(isset($msg)): ?>
        <p style="color : red;" ><?php echo $msg; ?></p>
    <?php endif; ?>
</body>
</html>
