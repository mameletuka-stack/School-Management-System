<?php
$host = 'localhost';
$user = 'root'; // Default XAMPP MySQL user
$password = ""; // Default XAMPP MySQL password
$dbname = 'school_managemnt';

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . mysqli_connect_error());
}
?>