<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST["message"];
    $notification_id = $_POST["notification_id"];

    $role = ["student", "teacher", "parent"]; 

    foreach ($roles as $role) {
        $stmt = $conn->prepare("INSERT INTO notifications (message, notification_id, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $message, $notification_id, $role);
        $stmt->execute();
    }

    echo "<h2>Notification Sent to All Users!</h2>";
}
?>