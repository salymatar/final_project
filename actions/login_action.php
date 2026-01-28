<?php

session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $conn = getDBConnection();
    
    $username = sanitizeInput($conn, $_POST['username']);
    $password = $_POST['password']; // Don't sanitize password before verification
    
    if (empty($username) || empty($password)) {
        closeDBConnection($conn);
        header("Location: ../pages/login.php?error=Please fill in all fields");
        exit();
    }
    
    $query = "SELECT user_id, username, password, full_name, role 
              FROM users 
              WHERE username = '$username'";
    
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = time();
            
            closeDBConnection($conn);
            
            header("Location: ../pages/dashboard.php");
            exit();
            
        } else {
            closeDBConnection($conn);
            header("Location: ../pages/login.php?error=Invalid username or password");
            exit();
        }
        
    } else {
        closeDBConnection($conn);
        header("Location: ../pages/login.php?error=Invalid username or password");
        exit();
    }
    
} else {
    header("Location: ../pages/login.php?error=Invalid request method");
    exit();
}
?>