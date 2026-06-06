<?php
include('db.php');

if (isset($_GET['receipt_id'])) {
    $receipt_id = $_GET['receipt_id'];

    $query = "SELECT * FROM fee_payment WHERE receipt_id = '$receipt_id'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "No receipt found.";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt #<?php echo $receipt_id; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        .receipt-box {
            border: 1px solid #ccc;
            padding: 20px;
            width: 400px;
        }
        h2 {
            text-align: center;
        }
        .btn-print {
            margin-top: 20px;
            display: block;
            text-align: center;
        }
        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt-box">
    <h2>Maluti Primary School</h2>
    <p><strong>Receipt ID:</strong> <?php echo $row['receipt_id']; ?></p>
    <p><strong>Invoice ID:</strong> <?php echo $row['invoice_id']; ?></p>
    <p><strong>Student ID:</strong> <?php echo $row['id']; ?></p>
    <p><strong>Amount Paid:</strong> <?php echo number_format($row['amount_paid'], 2); ?></p>
    <p><strong>Payment Date:</strong> <?php echo $row['payment_date']; ?></p>
    <p><strong>Amount Due:</strong> <?php echo number_format($row['amount_due'], 2); ?></p>
</div>

<div class="btn-print">
    <button onclick="window.print()">Print Receipt</button>
</div>

</body>
</html>