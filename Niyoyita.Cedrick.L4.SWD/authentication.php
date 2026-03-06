<?php
// Niyoyita Cedrick - L4 SWD
require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    // For demo purposes - you can change these credentials
    if($username == 'admin' && $password == 'admin123') {
        $_SESSION['username'] = $username;
        $_SESSION['fullname'] = 'Niyoyita Cedrick';
        $_SESSION['login_time'] = time();
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
}
?>