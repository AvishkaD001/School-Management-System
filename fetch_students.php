<?php
// Database connection
$servername = "localhost"; // Change if using a different server
$username = "root";
$password = "";
$dbname = "SchoolManagement";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch students based on the selected grade
if (isset($_POST['grade'])) {
    $grade = $_POST['grade']; // Get the grade from the POST request

    // Prepare SQL query
    $sql = "SELECT id, full_name, registration_id  FROM students WHERE grade = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $grade);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if students are found
    if ($result->num_rows > 0) {
        echo '<h3>Select a Student:</h3><div id="studentButtons">';
        while ($row = $result->fetch_assoc()) {
            echo '<button onclick="showMarksForm(' . $row['id'] . ')">' . htmlspecialchars($row['registration_id']) .'  '. htmlspecialchars($row['full_name']) . '</button>';
        }
        echo '</div>';
    } else {
        echo '<p>No students found for grade ' . htmlspecialchars($grade) . '.</p>';
    }

    $stmt->close();
} else {
    echo '<p>Error: No grade provided.</p>';
}

$conn->close();
?>
