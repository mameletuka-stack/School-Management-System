<?php
include ('db.php');
$result = mysqli_query($conn, "SELECT * FROM fee_payment");
echo "<h2>Receipt</h2>";
echo "<table border= '1'>
<tr>
<th>Receipt ID</th>
<th>ID</th>
<th>Amount Due</th>
<th>Amount Paid</th>
<th>Payment Date</th>
</tr>";

while ($row =
mysqli_fetch_assoc($result)) {
	echo "<tr>
	<td>{$row['receipt_id']}</td>
	<td>{$row['id']}</td>
	<td>{$row['amount_due']}</td>
	<td>{$row['amount_paid']}</td>
	<td>{$row['payment_date']}</td>
	</tr>";
}
echo "</table>";

?>