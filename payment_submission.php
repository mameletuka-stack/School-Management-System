<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school_managemnt";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $amount_paid = $_POST["amount_paid"];
    $payment_date = $_POST["payment_date"];
    $invoice_id = $_POST["invoice_id"];
    $receipt_id = $_POST["receipt_id"];
    $amount_due = $_POST["amount_due"];

    if (!$id || !$amount_paid || !$payment_date || !$invoice_id || !$receipt_id || !$amount_due) {
        echo "Error: Missing values.";
        exit();
    }

    $sql = "INSERT INTO fee_payment (id, amount_paid, payment_date, invoice_id, receipt_id, amount_due) 
            VALUES ('$id', '$amount_paid', '$payment_date', '$invoice_id', '$receipt_id', '$amount_due')";

    if ($conn->query($sql) === TRUE) {
        echo "Payment recorded successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>