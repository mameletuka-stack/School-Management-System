<?php
session_start();
//verify if the user has logged in is the admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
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
<h1>Admin Dashboard</h1>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<div class="menu">
<a href="manage_users.php">Manage Users</a>
<a href="manage_student.php">Manage Students</a>
<a href="manage_teachers.php">Manage Teacher</a>
<a href="payment_tracking.php">Track Payments</a>
<a href="view_all.php">View Reports</a>
<a href="view_invoice.php">View Invoices</a>
<a href="view_receipt.php">View Receipts</a>
<a href="notifications.html">Notification</a>
<a href="logout.php">Logout</a>
</div>
</div>
</body>
</html>

	