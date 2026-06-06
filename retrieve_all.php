<?php
$host = 'localhost';
$username = 'root';  
$password = "";      
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all payments
$result = $conn->query("SELECT * FROM fee_payment");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Payments</title>
</head>
<body>
    <h2>All Fee Payments</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Amount Paid</th>
            <th>Payment Date</th>
            <th>Amount Due</th>
        </tr>
        <?php
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['amount_paid']}</td>
                    <td>{$row['payment_date']}</td>
                    <td>{$row['amount_due']}</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>