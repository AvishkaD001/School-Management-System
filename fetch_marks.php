<?php

// Include the configuration file for database connection
include 'Config.php';

// Check if the connection is successful
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Query to fetch marks based on teacher's subject
$teacher_subject = 'Maths'; // This should ideally come from the logged-in teacher's session or input
$sql = "SELECT smarks.id, students.name AS student_name, students.grade, teachers.subject, smarks.smarks
        FROM smarks
        JOIN students ON smarks.student_id = students.id
        JOIN teachers ON smarks.subject_id = teachers.id
        WHERE teachers.subject = ?";

// Prepare and execute the statement
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Statement preparation failed: ' . $conn->error);
}

// Bind the parameter and execute
$stmt->bind_param('s', $teacher_subject);
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$data = [];

// Fetch data row by row
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Output the data as JSON
header('Content-Type: application/json');
echo json_encode($data);

// Close the statement and connection
$stmt->close();
$conn->close();

?>
