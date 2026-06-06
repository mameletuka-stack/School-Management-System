<?php
$to = ["student@malutips.com", "teacher@malutips.com", "parent@malutips.com"];
$subject = "New School Notification";
$message = "Important update from the school!";
$headers = "From: admin@malutips.com";

foreach ($to as $recipient) {
    mail($recipient, $subject, $message, $headers);
}

echo "Email notifications sent!";
?>