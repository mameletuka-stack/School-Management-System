<?php
session_start();
//verify if the user has logged in is the parent
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'parent') {
	header('Location:login.php');
	exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>admin_dashboard</title>
<style>
body {
	font-family:Arial, sans-serif;
	background-color: #f4f4f4;
	margin: 0;
    padding: 0;
}
.container {
	margin: 20px;
}
h1 {
	color:#333;
}
.menu {
	margin-top: 20px;
}
.menu a {
	text-decoration:none;
	color:#fff;
	background-color:#007bff;
	padding:10px 20px;
	border-radius: 5px
	margin-right:10px;
}
.menu a:hover {
	background-color:#0056b3;
}
</style>
</head>
<body>
<div class="container">
<h1>Parent Dashboard</h1>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<div class="menu">

<a href="view_attendance.php">View Attendance</a>
<a href="view_reports.php">View Reports</a>
<a href="invoice.php">View Invoice</a>
<a href="receipt.php">View Receipt</a>
<a href="notification.html">Fee_Notifications</a>
<a href="logout.php">Logout</a>
</div>
</div>
</body>
</html>