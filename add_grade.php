<?php
$host = 'localhost';
$username = 'root';  
$password = "";      
$db_name = 'school_managemnt';
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Add grades
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addGrade'])) {
    $id = $_POST['id'];
    $subject = $_POST['subject'];
    $grade = $_POST['grade'];

    $sql = "INSERT INTO grades (id, subject, grade) VALUES ($id, '$subject', $grade)";
    if ($conn->query($sql)) {
        echo "Grade added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}



// Generate report card
if (isset($_GET['generateReport'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT AVG(grade) AS average_grade FROM grade WHERE id = $id";
    $result = $conn->query($sql);
    if (!$result) {
        die("Query failed: " . $conn->error);
    }

    // Check if student has grades
    if ($row = $result->fetch_assoc()) {
        if (!is_null($row['average_grade'])) {
            $average_grade = round($row['average_grade'], 2); // Round to 2 decimal places
            echo "ID: $id | Average Grade: $average_grade";
        } else {
            echo "No grades available for ID: $id.";
        }
    } else {
        echo "No data found for ID: $id.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
<title>grade</title>

</head>
<body>
<form method="POST" action="add_grade.php">
    <h2>Add Grades</h2>
    <label for="id">ID:</label>
    <input type="number" name="id" required><br>
    <label for="subject">Subject:</label>
    <input type="text" name="subject" required><br>
    <label for="grade">Grade:</label>
    <input type="number" step="0.01" name="grade" required><br>
    <button type="submit" name="addGrade">Submit</button>
</form>
<form method="GET" action="add_grade.php">
    <h2>Generate Report Card</h2>
    <label for="id">ID:</label>
    <input type="number" name="id" required><br>
    <button type="submit" name="generateReport">Generate</button>
</form>
</body>
</html>