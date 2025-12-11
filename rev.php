<?php
include 'db.php';

// Retrieve student data from form
$name = $_POST['name'];
$roll_number = $_POST['roll_number'];
$exam_date = $_POST['exam_date'];

// Insert student data into the database
$sql = "INSERT INTO students (name, roll_number, exam_date) VALUES ('$name', '$roll_number', '$exam_date')";
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully<br>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Fetch the latest record for the hall ticket
$last_id = $conn->insert_id;
$sql = "SELECT * FROM students WHERE id = $last_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<h2>Hall Ticket</h2>";
    echo "<p><strong>Name:</strong> " . $row['name'] . "</p>";
    echo "<p><strong>Roll Number:</strong> " . $row['roll_number'] . "</p>";
    echo "<p><strong>Exam Date:</strong> " . $row['exam_date'] . "</p>";
} else {
    echo "No results found";
}

$conn->close();
?>