<?php

$conn = mysqli_connect("localhost", "root", "", "college_db");

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$message = $_POST['message'];

$sql = "INSERT INTO enquiry (name, email, course, message)
        VALUES ('$name', '$email', '$course', '$message')";

if(mysqli_query($conn, $sql)){
    header("Location: enquiry.html?success=1");
} else {
    header("Location: enquiry.html?error=1");
}

exit();

?>