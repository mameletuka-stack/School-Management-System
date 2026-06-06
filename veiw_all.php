<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school_managemnt";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch report cards based on the columns in your image
$sql = "SELECT id, term, term_grade, status FROM report_cards";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - View Report Cards</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>All Students' Report Cards</h2>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Term</th>
            <th>Term Grade</th>
            <th>Status</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row["id"]; ?></td>
            <td><?= $row["term"]; ?></td>
            <td><?= $row["term_grade"]; ?></td>
            <td><?= $row["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>