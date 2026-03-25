<?php
$conn = mysqli_connect("localhost", "root", "", "college_db");

$result = mysqli_query($conn, "SELECT * FROM about WHERE id=1");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Website</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* STICKY FOOTER FIX */
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <h1>Shreeyash College of Engineering and Technology, Chh. Sambhajinagar</h1>
    </div>

    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="aboutus.php">about us</a></li>
            <li><a href="enquiry.html">Enquiry</a></li>
            <li><a href="contact.html">Contact us</a></li>
        </ul>
    </nav>
</header>

<div class="main-content">
    <section class="about">
        <h1>About Us</h1>

        <p>
            <?php echo $row['content']; ?>
        </p>
    </section>
</div>

<footer>
    <div class="footer-container">

        <div class="footer-section">
            <h3>SYCET, chh. Sambhajinagar</h3>
            <p>Providing quality education since 2008.</p>
        </div>

        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="aboutus.php">about us</a></li>
                <li><a href="enquiry.html">enquiry</a></li>
                <li><a href="contact.html">contact us</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>Contact</h3>
            <p>Email: sycet@gmail.com</p>
            <p>Phone: 0000000000</p>
        </div>

    </div>
</footer>

</body>
</html>