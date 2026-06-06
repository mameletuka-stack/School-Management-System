<?php
$host = 'localhost';
$username = 'root';  
$password = "";      
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$paymentData = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Prepare statement to safely query the database
    $stmt = $conn->prepare("SELECT * FROM fee_payment WHERE id = ?");
    $stmt->bind_param("s", $id);  // "s" means string type
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $paymentData[] = $row;
        }
    } else {
        echo "<p>No payment records found for ID: $id.</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Payment</title>
</head>
<body>
    <h2>Track Payment</h2>
    <form action="payment_track.php" method="POST">
        <input type="text" name="id" placeholder ID" required>
        <button type="submit">Search</button>
    </form>

    <?php if (!empty($paymentData)) { ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Amount Paid</th>
                <th>Payment Date</th>
                <th>Amount Due</th>
            </tr>
            <?php foreach ($paymentData as $row) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']); ?></td>
                    <td><?= htmlspecialchars($row['amount_paid']); ?></td>
                    <td><?= htmlspecialchars($row['payment_date']); ?></td>
                    <td><?= htmlspecialchars($row['amount_due']); ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
	<a href="retrieve_all.php"style="color:green; font-weight;">Retrieve All</a><br>
</body>
</html>