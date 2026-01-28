<?php

session_start();

$_SESSION = array();

session_destroy();

header("Location: login.php?success=You have been logged out successfully");
exit();
?>