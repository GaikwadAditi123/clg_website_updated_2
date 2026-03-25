<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "college_db");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM enquiry WHERE id=$id");
    header("Location: view_enquiry.php");
}

$result = mysqli_query($conn, "SELECT * FROM enquiry");
?>

<!DOCTYPE html>
<html>
<head>
<title>Enquiry Data</title>

<style>
body { margin:0; font-family:Arial; display:flex; flex-direction:column; min-height:100vh; }

.admin-header { background:#004080; color:white; padding:25px; text-align:center; }
.admin-top { color:#FFD700; font-size:20px; }
.admin-college { font-size:22px; }

.container { display:flex; flex:1; }

.sidebar { width:220px; background:#2c2c2c; }
.sidebar a { display:block; color:white; padding:12px; text-decoration:none; }
.sidebar a:hover { background:#4CAF50; }

.main { flex:1; padding:20px; background:#f4f4f4; }

table { width:100%; background:white; border-collapse:collapse; }
th, td { padding:10px; border:1px solid #ccc; }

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

    
     .logout {
            background: red;
            text-align: center;
        }

</style>
</head>

<body>

<div class="admin-header">
    <div class="admin-top">ADMIN PANEL</div>
    <div class="admin-college">Shreeyash College of Engineering and Technology</div>
</div>

<div class="container">

<div class="sidebar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_about.php">Manage About Us</a>
    <a href="manage_banners.php">Manage Banners</a>
    <a href="view_contact.php">Contact Data</a>
    <a href="view_enquiry.php">Enquiry Data</a>
   <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main">

<h2>Enquiry Data</h2>

<table>
<tr>
<th>Name</th><th>Email</th><th>Course</th><th>Message</th><th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><a href="?delete=<?php echo $row['id']; ?>">Delete</a></td>
</tr>
<?php } ?>

</table>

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