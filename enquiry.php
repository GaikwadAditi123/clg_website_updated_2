<?php

$conn = mysqli_connect("localhost", "root", "", "college_db");

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$message = $_POST['message'];

$sql = "INSERT INTO enquiry (name, email, course, message)
        VALUES ('$name', '$email', '$course', '$message')";

if(mysqli_query($conn, $sql)){
    echo "Enquiry Submitted Successfully!";
} else {
    echo "Error!";
}

?>