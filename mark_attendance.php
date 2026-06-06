<?php
$host = 'localhost';
$username = 'root'; 
$password = "";      
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Mark attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['markAttendance'])) {
    $id = $_POST['id'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO attendances (id, date, status) VALUES ($id, '$date', '$status')";
    if ($conn->query($sql)) {
        echo "Attendance marked successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}


?>