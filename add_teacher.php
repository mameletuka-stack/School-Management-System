<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "school_managemnt";

$conn = new mysqli($host, $user, $password, $db_name);

if ($conn->connect_error) {
	die("database connection failed: " . $conn->connect_error);
}

//Add new teacher 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_teacher'])) {
	$name = $_POST['name'];
	$email = $_POST['email'];
	$phone = $_POST['phone'];
	$subject = $_POST['subject'];
	$class_assigned = $_POST['class_assigned'];
	
	$sql = "INSERT INTO teachers (name, email, phone, subject, class_assigned) VALUES ('$name', '$email', '$phone', '$subject', '$class_assigned')";
	if ($conn->query($sql) === TRUE) {
		echo "Teacher added successfully!";
	} else {
		echo "Error: " . $conn->error;
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Teacher</title>
</head>
<body>
<h2>Add New Teacher</h2>
<form method = "POST">
<label for ="name">Name:</label>
<input type="text" id="name" name="name" required>
<label for ="email">Email:</label>
<input type="text" id="email" name="email" required>
<label for ="phone">Phone:</label>
<input type="text" id="phone" name="phone" required>
<label for ="subject">Subject:</label>
<input type="text" id="subject" name="subject" required>
<label for ="class_assigned">Class_assigned:</label>
<input type="text" id="class_assigned" name="class_assigned" required>
<button type="submit" name="add_teacher">Add Teacher</button>
</form>


</body>
</html>