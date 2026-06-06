<?php
$host = 'localhost';
$username = 'root';  // Replace with your MySQL username
$password = "";      // Replace with your MySQL password
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//generate a report card
if (isset($_GET['generateReport'])) {
	$id = $_GET['id'];
	$sql = "SELECT AVG(grade) as total_grade FROM grade WHERE id = $id";
	$result = $conn->query($sql);
	
	if($row = $result->fetchassoc()) {
		$total_grade = $row['total_grade'];
		echo "ID: $id | Total Grade: $total_grade<br>";
	} else {
		echo "No grade found!";
	}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>grade</title>

</head>
<body>
<form method="GET" action="add_grade.php">
    <h2>Generate Report Card</h2>
    <label for="id">ID:</label>
    <input type="number" name="id" required><br>
    <button type="submit" name="generateReport">Generate</button>
</form>
</body>
</html>