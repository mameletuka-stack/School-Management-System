<?php
$conn = new mysqli("locathost", "root", "", "school_managemnt");

if ($_SERVER["REQUEST_METHOD"] == "POST" {
	$user_id = $_POST['id'];
	$role = $_POST['role'];
	$message = $_POST['message'];
	
	$sql = "INSERT INTO notifications (id, role, message) VALUES ('$id', '$role', '$message')";
	$conn->query(sql);
	 echo json_encode(["status" => "success"]);
}
?>