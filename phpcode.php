<?php

$conn = mysqli_connect("localhost", "root", "", "college_db");

if(!$conn){
    die("Connection Failed");
}

$name = $_POST['name'];
$email = $_POST['Email'];
$mobile = $_POST['Mobile'];
$message = $_POST['Message'];

$sql = "INSERT INTO conta (name, email, mobile, message)
        VALUES ('$name', '$email', '$mobile', '$message')";

if(mysqli_query($conn, $sql)){
    echo "Data Saved Successfully!";
} else {
    echo "Error!";
}

?>