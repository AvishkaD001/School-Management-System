<?php
session_start();
include 'config.php'; // Include the database connection

// Check if the teacher is logged in and session variables are set
if (!isset($_SESSION['id'])) {
    exit("You must be logged in to send a message.");
}

// Fetch teacher details from session
$teacher_id = $_SESSION['id']; // Use the correct session variable

// Fetch additional teacher details from the database
$stmt = $conn->prepare("SELECT registration_id, full_name, subject, class FROM teachers WHERE id = ?");
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("s", $teacher_id);
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}

$stmt->bind_result($registration_id, $full_name, $subject, $class);
if (!$stmt->fetch()) {
    die("No teacher found with the given ID.");
}
$stmt->close();

// Handle the form submission to insert message into the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $purpose = $_POST['purpose'];
    $message = $_POST['message'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO teachermessages (teacher_id, full_name, subject, class, purpose, message) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    // Insert the teacher's registration_id instead of teacher_id
    $stmt->bind_param("ssssss", $registration_id, $full_name, $subject, $class, $purpose, $message);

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
    <title>Send Teacher Message</title>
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
                <li><a href="Teachertimetableshow.php">TimeTables</a></li>
                <li><a href="teachereventsview.php">Events</a></li>
                <li><a href="AddMarks.php">Add Marks</a></li>
                <li><a href="ViewMarks.php">View Marks</a></li>
                <li><a href="Teachesmassages.php">Messages</a></li>
                <li><a href="teacherAnnoucement.php">Announcements</a></li>
                <li><a href="TeacherSuuport.php"class="active">Support</a></li>
                <li><a href="Teachersendmassages.php">Send Messages</a></li>
                <li><a href="Teacherprofile.php">Profile</a></li>
       </ul>
   </nav>
</header>

<div class="container44">
    <h1>Send a Message</h1>
    <form action="#" method="POST">
        <label for="teacher-id">Teacher ID:</label>
        <input type="text" id="teacher-id" name="teacher-id" value="<?php echo htmlspecialchars($registration_id); ?>" readonly>

        <label for="name">Your Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($full_name); ?>" readonly>

        <label for="subject">Subject:</label>
        <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" readonly>

        <label for="class">Class:</label>
        <input type="text" id="class" name="class" value="<?php echo htmlspecialchars($class); ?>" readonly>

        <label for="purpose">Purpose:</label>
        <input type="text" id="purpose" name="purpose" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit">Send</button>
    </form>
</div>

</body>
</html>
