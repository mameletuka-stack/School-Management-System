<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "school_managemnt";

$conn = new mysqli($host, $user, $password, $db_name);

if ($conn->connect_error) {
	die("database connection failed: " . $conn->connect_error);
}
//add new class
if (isset($_POST['add_class'])) {
	$class_name = $_POST['class_name'];
	$query = "INSERT INTO classs (class_name) VALUES ($class_name')";
	mysqli_query($conn, $query);
	echo "Class added successfully!";
}
//update class
if (isset($_POST['update_class'])) {
	$class_id = $_POST['class_id'];
$query = "UPDATE classs SET class_name = '$class_name' WHERE id='$class_id'";
mysqli_query($conn, $query);
echo "Class updated successfully!";
}

//delete class
if (isset($_POST['delete_class'])) {
	$class_id = $_POST['class_id'];
	$query = "DELETE FROM classs WHERE id='$class_id'";
		mysqli_query($conn, $query);
	echo "Class deleted successfully!";
}
?>