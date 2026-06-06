<?php
session_start();

//ensure only admin can access
if (!isset($_SESSION['role']) ||$_SESSION['role'] !=='admin') {
	header("Location: login.php");
	exit();
}

$host = "localhost";
$user = "root";
$password = "";
$db_name = "school_managemnt";

$conn = new mysqli($host, $user, $password, $db_name);

if ($conn->connect_error) {
	die("database connection failed: " . $conn->connect_error);
}
//fetch all students
$query = "SELECT id, report_id, term, term_grade, status FROM report_cards";
$result = $conn->query($query);
if (!$result) {
	die ("Error executing query: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - All Student Reports</title>
	<style>
	body { font-family: Arial, sans-serif; padding:20px;}
	table { width: 100%; border-collapse: collapse; margin-top: 20px;}
	th, td {padding: 10px; border:1px solid $dd; text_align:center;}
	th { background-color:#4CAF50; color:white; }
	</style>
</head>
    <h2>All Student Reports</h2>
    <?php if ($result->num_rows > 0 ) ?>
        <table>
            <tr>
                <th>Report ID</th>
                <th>Term Grade</th>
                <th>Status</th>
                <th>Term</th>
            </tr>
			<?php while ($row = $result->fetch_assoc())  { ?>    
			<tr>
		   <td><?= htmlspecialchars($record['report_id']); ?></td>
           <td><?= htmlspecialchars($record['term_grade']); ?></td>
           <td><?= htmlspecialchars($record['status']); ?></td>
           <td><?= htmlspecialchars($record['term']); ?></td>
			</tr>
			<?php }?>
			</table>
			
			</body>
			</html>