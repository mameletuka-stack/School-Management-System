<?php

//Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
	header("Location: login.php");
	exit();
}

//Get current user data
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
	session_destroy();
	header("Location: login.php");
	exit();
}

$current_user = $result->fetch_assoc();
?>