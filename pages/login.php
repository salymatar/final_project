<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-box">
                <h2>🛒 POS System Login</h2>
                
                <?php
                if (isset($_GET['error'])) {
                    $error = htmlspecialchars($_GET['error']);
                    echo '<div class="alert alert-error">' . $error . '</div>';
                }
                
                if (isset($_GET['success'])) {
                    $success = htmlspecialchars($_GET['success']);
                    echo '<div class="alert alert-success">' . $success . '</div>';
                }
                ?>
                
                <form action="../actions/login_action.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required 
                               placeholder="Enter your username" autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Enter your password">
                    </div>
                    <button type="submit" class="btn">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>