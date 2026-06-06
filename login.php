 
<!DOCTYPE html>
<html lang="en">
<head>
<title>school Login</title>
<style>
body {
	font-family: Arial, sans-serif;
	background-color: #f4f4f9;
}
.login-container {
	width: 100%;
	margin: 1oopx auto;
	padding: 20px;
	background: #fff;
	border-radius: 5px;
}
input {
	width: 100%;
	padding: 10px;
	margin: 10px 0;
	border: 1px solid #ddd;
	border-radius: 5px;
}
button {
	width: 100%;
	padding: 10px;
	background: #333333;
	color: blue;
	border: none;
	border-radius: 5px;
	cursor: pointer;
}
button:hover (
background: #218838;
}
</style>
</head>
<body>
<div class="login-container">
<h2>Login</h2>
<form action="auth.php" method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
</div>
</body>
</html>