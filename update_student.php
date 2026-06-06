<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "school_managemnt";

$conn = new mysqli($host, $user, $password, $db_name);

if ($conn->connect_error) {
	die("database connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] =="POST"){
   $name=$_POST['full_name'];
   $dob=$_POST['dob'];
   $gender=$_POST['gender'];
   $class_id=$_POST['class_id'];
   $year=$_POST['academic_year'];
   
   $sql = "INSERT INTO students (full_name,date_of_birth, gender, class_id, academic_year)VALUES('$name', '$dob', '$gender', '$class_id', '$year')";
   if (mysqli_query($conn, $sql)) {
		echo "Student updated successfully!";
	} else {
		echo "Error: " . $conn->error;
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Student</title>
</head>
<body>
<h2>Update Student</h2>
<form method = "POST">
<label for ="full_name">Full_Name:</label>
<input type="text" id="full_name" name="full_name" required>
<label for ="dob">Dob:</label>
<input type="date" id="dob" name="dob" required>
<select name="gender" required>
<option value="Male">Male</option>
<option value="Female">Female</option>
<label for ="class_id">Class_id:</label>
<input type="text" id="class_id" name="class_id" required>
<label for ="academic_year">Academic_Year:</label>
<input type="text" id="academic_year" name="academic_year" required>
<button type="submit" name="update_student">Update Student</button>
</form>
</body>
</html>