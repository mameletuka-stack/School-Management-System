<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notification_id = $_POST["notification_id"];
    $role = $_POST["role"];

    // Fetch message based on notification ID and role
    $stmt = $conn->prepare("SELECT message, timestamp FROM notifications WHERE notification_id = ? AND role = ?");
    $stmt->bind_param("is", $notification_id, $role);
    $stmt->execute();
    
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $notification = $result->fetch_assoc();
        echo "<h2>Notification Found!</h2>";
        echo "<p><strong>Message:</strong> " . $notification['message'] . "</p>";
        echo "<p><strong>Date Sent:</strong> " . $notification['timestamp'] . "</p>";
    } else {
        echo "<h2>No notification found for this ID and role.</h2>";
    }
}
?>