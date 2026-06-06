<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "school_managemnt";

$conn = new mysqli($host, $user, $password, $db_name);

if ($conn->connect_error) {
	die("database connection failed: " . $conn->connect_error);
}
//delete student
if (isset($_GET['delete'])) {
	$id =$_GET['delete'];
	$conn->query("DELETE FROM students WHERE id=$id");
	echo "<p style='color:green;'>Student deleted successfully!</p>";
}

//fetch all students
$result = $conn->query("SELECT * FROM students");

$conn->query("UPDATE students SET total_fee = 5000 WHERE id = $id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Students</title>
<style>
body {
	font-family: Arial, sans-serif;
	margin: 20px;
}
table {
	width: 100%;
	border-collapse: collapse;
}
table, th, td {
	border: 1px solid black;
}
th, td {
	padding: 10px;
	text-align: left;
}
.action-links a {
	margin-right: 10px;
	text-decoration: none;
	color: blue;
}
</style>
</head>
<body>
<h1>Manage Students</h1>
<!--link to add new student-->
<a href="add_Student.php"style="color:green; font-weight: bold; ">Add New Student</a><br>
<a href="update_student.php"style="color:green; font-weight: bold; ">Update Student</a><br>
<a href="view_attendance.php"style="color:green; font-weight;">View Attendance</a><br>
<a href="view_all.php"style="color:green; font-weight;">View Report</a><br>
<br><br>

<!--display all students-->
<table>
<thead>
<tr>
<th>ID</th>
<th>Full_Name</th>
<th>Gender</th>
<th>Class ID</th>
<th>Academic Year</th>
<th>Actions</th>
</tr>
</thead>
</tbody>
<?php while ($row = $result->fetch_assoc()) {?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo htmlspecialchars($row['full_name']); ?></td>
<td><?php echo htmlspecialchars($row['gender']); ?></td>
<td><?php echo htmlspecialchars($row['class_id']); ?></td>
<td><?php echo htmlspecialchars($row['academic_year']); ?></td>
<td class="action-links">
<a href="update_student.php?id=<php echo $row['id']; ?">Update</a>
<a href="?delete=<?php echo $row['id']; ?>"onclick="return confirm(Are you sure you want to delete this student?);">Delete</a>
</td>
</tr>
<?php } ?>
<tbody>
</table>
</body>
</html>