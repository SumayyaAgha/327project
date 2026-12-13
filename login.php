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
        <button type="submit" class="btn btn-primary">Log in</button>
        <a href="sign-up.php" class="btn btn-secondary">Sign up</a>
    </div>
    </form>
</body>
</html>
