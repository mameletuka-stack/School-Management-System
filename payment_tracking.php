<?php
$host = 'localhost';
$username = 'root';  
$password = "";      
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_date = $_POST['payment_date'];
    $amount_due = $_POST['amount_due']; 
    $sql = "INSERT INTO fee_payment (id, amount_paid, payment_date,amount_due)
            VALUES ('$id', '$amount_paid', '$payment_date','$amount_due')";

    if ($conn->query($sql) === TRUE) {
        echo "Payment tracked successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
//retrieve data
$result = $conn->query("SELECT * FROM fee_payment");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .form-container {
            max-width: 500px;
            margin: auto;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Track Fee Payment</h2>
        <form action="payment_tracking.php" method="POST">
            <input type="text" name="id" placeholder="ID" required>
            <input type="number" name="amount_paid" placeholder="Amount Paid" required>
            <input type="date" name="payment_date" required>
			  <input type="number" name="amount_due" placeholder="Amount Due" required>
            <button type="submit">Track Payment</button>
        </form>
    </div>
</body>
</html>