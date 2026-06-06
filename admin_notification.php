<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Notification</title>
</head>
<body>
    <h2>Admin Notification Form</h2>
    <form action="save_notification.php" method="POST">
        <label>Message:</label>
        <input type="text" name="message" required>
        <br>
        <label>Notification ID:</label>
        <input type="number" name="notification_id" required>
        <br>
        <button type="submit">Send Notification</button>
    </form>
</body>
</html>