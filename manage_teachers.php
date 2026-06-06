<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "school_managemnt";

$conn = new mysqli($host, $user, $password, $db_name);

if ($conn->connect_error) {
	die("database connection failed: " . $conn->connect_error);
}
//delete teacher
if (isset($_GET['delete'])) {
	$id =$_GET['delete'];
	$conn->query("DELETE FROM teachers WHERE id=$id");
	echo "<p style='color:green;'>Teacher deleted successfully!</p>";
}

//fetch all teachers
$result = $conn->query("SELECT * FROM teachers");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Teachers</title>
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
<h1>Manage Teachers</h1>
<!--link to add new teache-->
<a href="add_teacher.php"style="color:green; font-weight: bold; ">Add New Teacher</a><br>
<a href="udate_teacher.php"style="color:green; font-weight: bold; ">Update Teacher</a><br>
<a href="attendance_management.php"></a>
<a href="mark_attendance.html"style="color:green; font-weight;">Mark Attendance</a><br>
<a href="add_grade.html"style="color:green; font-weight;">Add Grade</a><br>
<br><br>

<!--display all teachers-->
<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Subject</th>
<th>Class Assigned</th>
<th>Actions</th>
</tr>
</thead>
</tbody>
<?php while ($row = $result->fetch_assoc()) {?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td><?php echo htmlspecialchars($row['subject']); ?></td>
<td><?php echo htmlspecialchars($row['class_assigned']); ?></td>
<td class="action-links">
<a href="update_teacher.php?id=<php echo $row['id']; ?">Update</a>
<a href="?delete=<?php echo $row['id']; ?>"onclick="return confirm(Are you sure you want to delete this teacher?);">Delete</a>
</td>
</tr>
<?php } ?>
<tbody>
</table>
</body>
</html>