<!DOCTYPE HTML>
<html>
    <head>
        <title>Bean Theory - Signup</title>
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
                <label for="first-name">First name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="field">
                <label for="last-name">Last name</label>
                <input type="text" name="last_name" required>
            </div>
        </div>
        <label for="email">Email</label>
        <input type="email" name="email" required>
        <label for="password">Password</label>
        <input type="password" name="password" required>
        <label for="confirm-password">Confirm password*</label>
        <input type="password" name="confirm_password" required>
        <label for="address">Address</label>
        <input type="text" name="address" required>
        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">Sign up</button>
            <a href="login.php" class="btn btn-secondary">Log in</a>
        </div>
    </form>


</body>
</html>
