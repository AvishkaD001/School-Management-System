<?php
session_start();

$servername = "localhost"; // Change if using a different server
$username = "root"; // Default username for local MySQL
$password = ""; // Default password for local MySQL
$dbname = "SchoolManagement";

// Create PDO connection
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

// Fetch teacher's subject by teacher ID
if (isset($_SESSION['id'])) {
    $teacherId = $_SESSION['id']; // Get the teacher ID from the session

    // Debugging: Check the incoming teacher ID
    error_log('Received teacher_id: ' . $teacherId);

    // Query to get the subject directly from the teachers table
    $stmt = $pdo->prepare('
        SELECT subject
        FROM teachers
        WHERE id = :id
    ');

    $stmt->bindParam(':id', $teacherId, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch the result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        // Return the subject as a JSON response
        echo json_encode(['subject' => $result['subject']]);
    } else {
        // Debugging: Log error if no subject is found
        error_log('No subject assigned to teacher: ' . $teacherId);
        echo json_encode(['error' => 'No subject assigned to this teacher']);
    }
} else {
    echo json_encode(['error' => 'Teacher ID is required']);
}
?>