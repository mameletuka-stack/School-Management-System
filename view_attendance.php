<?php
$host = 'localhost';
$username = 'root';  
$password = "";      
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$attendanceData = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Debugging: Echo ID to confirm it's received
    echo "Searching for ID: " . htmlspecialchars($id) . "<br>";

    $stmt = $conn->prepare("SELECT * FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo "<p>No attendance records found for  ID: $id.</p>";
    } else {
        echo "<p>Records found!</p>";
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Attendance</title>
</head>
<body>
    <h2>Student Attendance Records</h2>
    <form action="" method="POST">
        <input type="text" name="id" placeholder="Enter ID" required>
        <button type="submit">View Attendance</button>
    </form>

    <?php if (!empty($attendanceData)) { ?>
        <table border="1">
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>
            <?php foreach ($attendanceData as $record) { ?>
                <tr>
                    <td><?= htmlspecialchars($record['date']); ?></td>
                    <td><?= htmlspecialchars($record['status']); ?></td>
                    <td><?= htmlspecialchars($record['attendance_id']); ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>