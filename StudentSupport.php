<?php
session_start();
include 'config.php'; // Include database connection

// Check if the student is logged in and session variables are set
if (!isset($_SESSION['id']) || !isset($_SESSION['registration_id']) || !isset($_SESSION['full_name']) || !isset($_SESSION['grade'])) {
    exit("You must be logged in to send a message.");
}

// Fetch student details from session
$student_id = $_SESSION['id']; // Student ID

// Fetch student details from database based on student_id
$sql = "SELECT registration_id, full_name, grade FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$stmt->bind_result($registration_id, $full_name, $grade);
$stmt->fetch();
$stmt->close();

// Handle the form submission to insert message into the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $purpose = $_POST['purpose'];
    $message = $_POST['message'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO studentmessages (student_id, student_grade, name, purpose, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $registration_id, $grade, $full_name, $purpose, $message);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script type='text/javascript'>alert('Message sent successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Message</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="Studenpage.css">
</head>

<body>

<header>
    <nav class="navbar">
        <div class="logo">
            <a href="#">Logo</a>
        </div>
        <ul class="nav-links">
            
        <li><a href="#">Dashboard</a></li>
                <li><a href="studentmarks.php">Marks</a></li>
                <li><a href="ViewTimetable.php">Time table</a></li>
                <li><a href="extraclasstt.php">Classes</a></li>
                <li><a href="Exam.php">Exams</a></li>
                <li><a href="Sportschedule.php">Sport Shedule</a></li>
                <li><a href="studentAnnoucement.php">Announcements</a></li>
                <li><a href="Studentviewevents.php">Events</a></li>
                <li><a href="studentmassages.php">Massages</a></li>
                <li><a href="Studentsendmassages.php">Send Massages</a></li>
                <li><a href="StudentSupport.php"class="active">Support</a></li>
                <li><a href="studentprofile.php">Profile</a></li>

        </ul>
    </nav>
</header>

<div class="container44">
    <h1>Send a Message</h1>
    <form action="#" method="POST">
        <label for="student-id">Student ID:</label>
        <input type="text" id="student-id" name="student-id" value="<?php echo htmlspecialchars($registration_id); ?>" readonly>

        <label for="student-grade">Student Grade:</label>
        <input type="text" id="student-grade" name="student-grade" value="<?php echo htmlspecialchars($grade); ?>" readonly>

        <label for="name">Your Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($full_name); ?>" readonly>

        <label for="purpose">Purpose:</label>
        <input type="text" id="purpose" name="purpose" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit">Send</button>
    </form>
</div>

</body>
</html>
