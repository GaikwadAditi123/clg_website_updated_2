<?php
session_start();

// if already logged in
if(isset($_SESSION['admin'])){
    header("Location: admin_dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        .login-box {
            width: 350px;
            margin: 100px auto;
            padding: 30px;
            background: white;
            box-shadow: 0px 0px 10px gray;
            border-radius: 5px;
            text-align: center;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
        }

        button {
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
            text-align: left;
            margin-left: 5%;
        }

        .top-error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <?php
    if(isset($_GET['error'])){
        if($_GET['error'] == "timeout"){
            echo "<p class='top-error'>Session expired! Please login again.</p>";
        } else {
            echo "<p class='top-error'>Invalid Username or Password</p>";
        }
    }
    ?>

    <form action="login_process.php" method="post" onsubmit="return validateLogin()">
        
        <input type="text" id="username" name="username" placeholder="Enter Username">
        <div class="error" id="userError"></div>

        <input type="password" id="password" name="password" placeholder="Enter Password">
        <div class="error" id="passError"></div>

        <button type="submit">Login</button>
    </form>
</div>

<script>
function validateLogin(){
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value.trim();

    let valid = true;

    document.getElementById("userError").innerHTML = "";
    document.getElementById("passError").innerHTML = "";

    if(username === ""){
        document.getElementById("userError").innerHTML = "Username is required";
        valid = false;
    }

    if(password === ""){
        document.getElementById("passError").innerHTML = "Password is required";
        valid = false;
    }

    return valid;
}
</script>

</body>
</html>