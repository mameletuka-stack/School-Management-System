<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST["message"];
    $notification_id = $_POST["notification_id"];
    $role = $_POST["role"];

    $stmt = $conn->prepare("INSERT INTO notifications (message, notification_id, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $message, $notification_id, $role);

    if ($stmt->execute()) {
        echo "Notification saved successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>