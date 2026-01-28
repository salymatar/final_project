<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Management System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <?php if (isset($_SESSION['user_id'])): ?>
        <header>
            <h1>🛒 POS Management System</h1>
            <div class="user-info">
                <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                <a href="/pages/logout.php" class="logout-btn">Logout</a>
            </div>
        </header>
        <?php endif; ?>