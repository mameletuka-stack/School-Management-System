<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "school_managemnt";
$conn = new mysqli($host, $user, $password, $db_name);

//check connection
if ($conn->connect_error) {
	die("Connection failed: " .$conn->connect_error);
}

//add user
if (isset($_POST['add_user'])) {
	$username = $_POST['username'];
	$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
	$role = $_POST['role'];
	
	$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
	if ($conn->query($sql) === TRUE) {
		echo "User added successfully!";
	} else {
		echo "Error: " . $sql . "<br>" . $conn->error;
	}
}
//delete user
if (isset($_GET['delete'])) {
	$id = $_GET['delete'];
	$conn->query("DELETE FROM users WHERE id=$id");
	echo "User deleted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<style>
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
</style>
</head>
<body>
<h2>Manage Users</h2>

<!--Add User Form-->
<form method="POST">
<label for="username">Username:</label>
<input type="text" id="username" name="username" required><br>
<label for="password">Password:</label>
<input type="password" id="password" name="password" required><br>
<label for="role">Role:</label>
<select id="role" name="role"required>
<option value="admin">Admin</option>
<option value="teacher":>Teacher</option>
<option value="student":>Student</option>
<option value="parent":>Parent</option>
</select><br>
<button type="submit" name="add_user">Add User</button>
</form>

<!-- User list-->
<h3>Current User</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()) {
	echo "<tr>";
	echo "<td>" . $row['id'] . "</td>";
	echo "<td>" . $row['username'] . "</td>";
	echo "<td>" .$row['role'] . "</td>";
	echo "<td>
	<a href='?delete=" . $row['id'] . "'>Delete</a>
	</td>";
	echo "</tr>";
}
?>
</tbody>
</table>
</body>
</html>
		