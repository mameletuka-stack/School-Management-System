<?php
$host = 'localhost';
$username = 'root';  
$password = "";      
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$examData = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Fetch exam results
    $stmt = $conn->prepare("SELECT * FROM report_cards WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $examData[] = $row;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Exam Reports</title>
</head>
<body>
    <h2>Student Exam Reports</h2>
    <form action="" method="POST">
        <input type="number" name="id" placeholder="Enter ID" required>
        <button type="submit">View Report</button>
    </form>

    <?php if (!empty($examData)) { ?>
        <table border="1">
            <tr>
                <th>Report ID</th>
                <th>Term Grade</th>
                <th>Status</th>
                <th>Term</th>
            </tr>
            <?php foreach ($examData as $record) { ?>
                <tr>
                    <td><?= htmlspecialchars($record['report_id']); ?></td>
                    <td><?= htmlspecialchars($record['term_grade']); ?></td>
                    <td><?= htmlspecialchars($record['status']); ?></td>
                    <td><?= htmlspecialchars($record['term']); ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p>No records found for the given  ID.</p>
    <?php } ?>
</body>
</html>