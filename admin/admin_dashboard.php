<?php
session_start();

// timeout 5 min
$timeout = 300;

if(isset($_SESSION['last_activity'])){
    if(time() - $_SESSION['last_activity'] > $timeout){
        session_unset();
        session_destroy();
        header("Location: admin_login.php?error=timeout");
        exit();
    }
}

$_SESSION['last_activity'] = time();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== HEADER FIXED ===== */
        .admin-header {
            background: #004080;
            color: white;
            padding: 25px 10px;
            text-align: center;
        }

        .admin-top {
            width: 100%;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #FFD700;
            margin-bottom: 5px;
        }

        .admin-college {
            width: 100%;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
        }

        /* ===== LAYOUT ===== */
        .container {
            display: flex;
            flex: 1;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 220px;
            background: #2c2c2c;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 14px;
            text-decoration: none;
            border-bottom: 1px solid #444;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #4CAF50;
        }

        .logout {
            background: red;
            text-align: center;
        }

        /* ===== MAIN ===== */
        .main {
            flex: 1;
            padding: 30px;
            background: #f4f4f4;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            width: 220px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
            background: #e6f2ff;
        }

        .card a {
            text-decoration: none;
            color: black;
            font-weight: bold;
        }

        /* ===== FOOTER ===== */
        footer {
            background: #004080;
            color: white;
            padding: 20px;
        }

        .footer-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .footer-section {
            width: 30%;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li a {
            color: white;
            text-decoration: none;
        }

    </style>
</head>
<body>

<!-- HEADER -->
<div class="admin-header">
    <div class="admin-top">ADMIN PANEL</div>
    <div class="admin-college">
        Shreeyash College of Engineering and Technology, Chh. Sambhajinagar
    </div>
</div>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_about.php">Manage About Us</a>
        <a href="manage_banners.php">Manage Banners</a>
        <a href="view_contact.php">Contact Data</a>
        <a href="view_enquiry.php">Enquiry Data</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">
        <h2>Welcome Admin 👋</h2>

        <div class="cards">
            <div class="card"><a href="manage_about.php">Manage About Us</a></div>
            <div class="card"><a href="manage_banners.php">Manage Banners</a></div>
            <div class="card"><a href="view_contact.php">View Contact Data</a></div>
            <div class="card"><a href="view_enquiry.php">View Enquiry Data</a></div>
        </div>
    </div>

</div>

<!-- FOOTER -->
<footer>
    <div class="footer-container">

        <div class="footer-section">
            <h3>SYCET, chh. Sambhajinagar</h3>
            <p>Providing quality education since 2008.</p>
        </div>

        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="manage_about.php">About</a></li>
                <li><a href="manage_banners.php">Banners</a></li>
                <li><a href="view_contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>Admin</h3>
            <p>Secure Admin Panel Access</p>
        </div>

    </div>
</footer>

</body>
</html>