
<?php
include('db.php');?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-box">
            <form action="login_check.php" method="post">
                <h4 class="login-font">Login</h4>
                <input class="login-input" type="text" name="username" placeholder="username" required>
                <input class="login-input" type="password" name="password" placeholder="password" required>
                <button class="login-button" type="submit" name="login">Login</button>
            </form>

        </div>
    </div>

</body>
</html>