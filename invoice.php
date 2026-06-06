<?php
include('db.php');
?>

<h2>Search Invoice by ID</h2>
<form method="GET" action="">
<input type="number" name="id" placeholder="Enter ID" required>
<button type="submit">View Invoice</button>
</form>

<?php
if (isset($_GET['id'])) {
	$id= $_GET['id'];
	echo "<h3>Invoices For id:$id</h3>";
	$query = "SELECT * FROM fee_payment WHERE id= '$id'";
	$result = mysqli_query($conn, $query);
	
	if (mysqli_num_rows($result) > 0) {
		
	    echo "<table border= '1'>
		<tr>
	<th>Invoice ID</th>
<th>Amount Due</th>
<th>Amount Paid</th>
<th>Payment Date</th>
</tr>";
	
	while ($row =
mysqli_fetch_assoc($result)) {
	echo "<tr>
	<td>{$row['invoice_id']}</td>
	<td>{$row['amount_due']}</td>
	<td>{$row['amount_paid']}</td>
	<td>{$row['payment_date']}</td>
	</tr>";
}
echo "</table>";
	} else {
		echo "<p>NO Invoice For ID: $id</p>";
	}
}
	?>