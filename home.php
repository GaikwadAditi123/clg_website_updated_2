<!DOCTYPE html>
<html>
<head>
    <title>College Website</title>
     <link rel="stylesheet" href="style.css">
    
</head>
<body>

<header>
    <div class="logo">
        <h1>Shreeyash College of Engineering and Technology, Chh. Sambhajinagar</h1>
    </div>

    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="aboutus.html">about us</a></li>
            <li><a href="enquiry.html">Enquiry</a></li>
            <li><a href="contact.html">Contact us</a></li>
        </ul>
    </nav>
</header>
    
    <?php
$images = glob("banners/*");
?>

<div class="slider">
    <?php foreach($images as $img){ ?>
        <img src="<?php echo $img; ?>" class="slide">
    <?php } ?>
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
                <li><a href="aboutus.html">about us</a></li>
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

  <script>
    let slides = document.querySelectorAll(".slide");
let i = 0;

function slider() {
    slides.forEach(s => s.style.display = "none");

    slides[i].style.display = "block";
    i++;

    if (i == slides.length) {
        i = 0;
    }
}

setInterval(slider, 2000);
slider();
    </script>

</body>
</html>
