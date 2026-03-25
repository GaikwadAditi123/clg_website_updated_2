<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if(empty($username) || empty($password)){
    header("Location: admin_login.php?error=1");
    exit();
}

if($username == "admin" && $password == "1234"){
    
    $_SESSION['admin'] = true;
    $_SESSION['last_activity'] = time(); // for timeout

    header("Location: admin_dashboard.php");
    
} else {
    header("Location: admin_login.php?error=1");
}

exit();
?>