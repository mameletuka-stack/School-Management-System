<?php
include('db.php');
?>
<h2>Search Receipt by ID</h2>
<form method="GET" action="">
<input type="number" name="id" placeholder="Enter ID" required>
<button type="submit">View Receipt</button>
</form>

<?php
if (isset($_GET['id'])) {
	$id= $_GET['id'];
	echo "<h3>Reciept For id:$id</h3>";
	$query = "SELECT * FROM fee_payment WHERE id= '$id'";
	$result = mysqli_query($conn, $query);
	
	if (mysqli_num_rows($result) > 0) {
		
	    echo "<table border= '1' cellspacing='0' cellpadding='8'>
    <tr>
	<th>Receipt ID</th>
<th>Invoice ID</th>
<th>Amount Due</th>
<th>Amount Paid</th>
<th>Payment Date</th>
</tr>";
	
	while ($row =
mysqli_fetch_assoc($result)) {
	echo "<tr>
	<td>{$row['receipt_id']}</td>
		<td>{$row['invoice_id']}</td>
	<td>{$row['amount_due']}</td>
	<td>{$row['amount_paid']}</td>
	<td>{$row['payment_date']}</td>
	<td><a href='print_receipt.php? receipt_id={$row['receipt_id']}'
	target='_blank'>print</a></td>
	</tr>";
}
echo "</table>";
	} else {
		echo "<p>NO Receipt For ID: $id</p>";
	}
}
	?>