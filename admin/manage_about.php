<?php
session_start();

// session timeout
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

// DB connection
$conn = mysqli_connect("localhost", "root", "", "college_db");

// update content
if(isset($_POST['update'])){
    $content = $_POST['content'];

    mysqli_query($conn, "UPDATE about SET content='$content' WHERE id=1");

    header("Location: manage_about.php?success=1");
    exit();
}

// fetch data
$result = mysqli_query($conn, "SELECT * FROM about WHERE id=1");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage About Us</title>
    <link rel="stylesheet" href="../style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* HEADER */
        .admin-header {
            background: #004080;
            color: white;
            padding: 25px 10px;
            text-align: center;
        }

        .admin-top {
            font-size: 20px;
            font-weight: bold;
            color: #FFD700;
            margin-bottom: 5px;
        }

        .admin-college {
            font-size: 22px;
            font-weight: bold;
        }

        /* LAYOUT */
        .container {
            display: flex;
            flex: 1;
        }

        /* SIDEBAR */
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
        }

        .sidebar a:hover {
            background: #4CAF50;
        }

        .logout {
            background: red;
            text-align: center;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 30px;
            background: #f4f4f4;
        }

        textarea {
            width: 100%;
            height: 200px;
            padding: 10px;
            font-size: 15px;
        }

        button {
            margin-top: 10px;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        .msg {
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* FOOTER */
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
        <h2>Edit About Us</h2>

        <?php if(isset($_GET['success'])){ ?>
            <p class="msg">Updated Successfully!</p>
        <?php } ?>

        <form method="post">
            <textarea name="content"><?php echo $row['content']; ?></textarea>
            <br>
            <button type="submit" name="update">Update</button>
        </form>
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