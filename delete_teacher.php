<?php
if (isset($_GET['delete'])) {
	$id =$_GET['delete'];
	$conn->query("DELETE FROM teachers WHERE id=$id");
	echo "Teacher deleted successfully!";
}
?>