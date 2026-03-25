<?php

$conn = mysqli_connect("localhost", "root", "", "college_db");

if(!$conn){
    header("Location: contact.html?error=1");
    exit();
}

$name = $_POST['name'];
$email = $_POST['Email'];
$mobile = $_POST['Mobile'];
$message = $_POST['Message'];

$sql = "INSERT INTO conta (name, email, mobile, message)
        VALUES ('$name', '$email', '$mobile', '$message')";

if(mysqli_query($conn, $sql)){
    header("Location: contact.html?success=1");
} else {
    header("Location: contact.html?error=1");
}

exit();

?>