<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// Upload
if(isset($_POST['upload'])){
    $file = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../banners/".$file);
}

// Delete
if(isset($_GET['delete'])){
    $img = $_GET['delete'];
    unlink("../banners/".$img);
    header("Location: manage_banners.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Banners</title>

<style>
/* ===== BODY & LAYOUT ===== */
/* ===== BODY & LAYOUT ===== */
body { 
    margin: 0; 
    font-family: Arial; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
}

.admin-header { 
    background: #004080; 
    color: white; 
    padding: 25px; 
    text-align: center; 
}

.admin-top { 
    color: #FFD700; 
    font-weight: bold; 
    font-size: 20px; 
}

.admin-college { 
    font-size: 22px; 
}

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
    padding: 12px; 
    text-decoration: none; 
}

.sidebar a:hover { 
    background: #4CAF50; 
}

.logout {
    background: red;
    text-align: center;
}

/* ===== MAIN CONTENT ===== */
.main { 
    flex: 1; 
    padding: 20px; 
    background: #f4f4f4; 
    max-width: 1200px;
    margin: 20px auto;
}

/* ===== UPLOAD FORM ===== */
.upload-form {
    margin-bottom: 30px;
}

.upload-form input[type="file"] {
    padding: 8px;
    margin-right: 10px;
}

.upload-form button {
    padding: 8px 15px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.upload-form button:hover {
    background-color: #0056b3;
}

/* ===== BANNER CONTAINER ===== */
.banner-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px; /* space between items */
}

.banner-item {
    width: calc((100% - 40px - 40px) / 3); 
    /* 100% container width
       - 2 gaps (20px * 2 = 40px)
       - container padding (20px left + 20px right = 40px)
       divide by 3 */
    position: relative;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
}

.banner-item img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
}

/* Hover effect for banners */
.banner-item:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}

/* Delete button */
.delete-btn {
    display: inline-block;
    margin: 10px 0;
    padding: 5px 10px;
    background-color: #dc3545;
    color: white;
    border-radius: 5px;
    text-decoration: none;
    transition: background-color 0.2s;
}

.delete-btn:hover {
    background-color: #a71d2a;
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

/* ===== RESPONSIVE ===== */
@media (max-width: 900px) {
    .banner-item {
        width: calc((100% - 20px) / 2); /* 2 per row on tablet */
    }
}

@media (max-width: 600px) {
    .sidebar { width: 100%; }
    .container { flex-direction: column; }
    .banner-item { width: 100%; } /* 1 per row on mobile */
    .footer-section { width: 100%; margin-bottom: 15px; }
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



<div class="main">

    <h2>Upload Banner Images</h2>

    <form method="post" enctype="multipart/form-data" class="upload-form">
        <input type="file" name="image" required>
        <button type="submit" name="upload">Upload</button>
    </form>

    <h2>All Banners</h2>

    <div class="banner-container">

        <?php
        $images = glob("../banners/*");

        foreach($images as $img){
            $img_name = basename($img);
            echo "<div class='banner-item'>";
            echo "<img src='$img' alt='$img_name'>";
            echo "<a href='?delete=$img_name' class='delete-btn'>Delete</a>";
            echo "</div>";
        }
        ?>

    </div>

</div>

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