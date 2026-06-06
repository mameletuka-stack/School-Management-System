<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'maluti_ps');

//Hardcoded user credentials (role=>[email, password])
$valid_users = [
'admin' => [
'email' => 'admin@malutips.com',
'password' => 'Admin@123',
'username' => 'admin'
],
'teacher' => [
'email' => 'teacher@malutips.com',
'password' => 'Teacher@123',
'username' => 'teacher'
],
'student' => [
'email' => 'student@malutips.com',
'password' => 'Student@123',
'username' => 'student'
],
'parent' => [
'email' => 'parent@malutips.com',
'password' => 'Parent@123',
'username' => 'parent'
]
];

$email = $_POST['email'];
$password = $_POST['password'];

//Check against hardcoded values
foreach ($valid_users as $role => $user) {
	if ($email === $user['email'] && $password === $user['password']) {
		$_SESSION['user_id'] = 1;
		$_SESSION['username'] = $user['username'];
		$_SESSION['role'] = $role;
		
		//Redirect to role-specific dashboard
		header("Location: {$role}_dashboard.php");
		exit();
	}
}

//If no match, redirect back to login
header("Location: login.php?error=invalid_credentials");
?>