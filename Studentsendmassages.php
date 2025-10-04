<?php
// Start the session
session_start();

// Include database connection (config.php)
include 'config.php';

// Initialize variables
$registration_id = '';
$send_id = '';
$object = '';
$message = '';

// Check if the session variable 'teacher_id' is set
if (isset($_SESSION['id'])) {
    $teacher_id = $_SESSION['id']; // Ensure this matches the session variable set during login

    // SQL query to fetch the registration ID from the teachers table
    $sql = "SELECT registration_id FROM students WHERE id = ?";

    // Prepare the SQL statement
    if ($stmt = $conn->prepare($sql)) {
        // Bind the parameter
        $stmt->bind_param("s", $teacher_id);

        // Execute the query
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();

        // Check if a record was found
        if ($result->num_rows > 0) {
            // Fetch the registration ID
            $row = $result->fetch_assoc();
            $registration_id = $row['registration_id'];
        } 

        // Close the statement
        $stmt->close();
    } else {
        echo "<p>Error preparing the SQL statement: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Session variable 'student_id' is not set.</p>";
}

// Form handling when POST request is made
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture the user ID, object, and message from the form
    $your_id = $_POST['your_id'];
    $user_id = $_POST['send_id'];
    $object = $_POST['object'];
    $message = $_POST['message'];

    // Validate the user ID format (must be SID-xxxxxx or TID-xxxxxx)
    if (!preg_match("/^(SID|TID)-\d+$/", $user_id)) {

        echo "<script type='text/javascript'>alert('Please enter a valid user ID (e.g., SID-000000 or TID-000000).');</script>";
    } elseif (empty($object) || empty($message)) {
        echo "<p>Please fill in all fields.</p>";
    } else {
        // Prepare the SQL query to insert the message into the database
        $sql = "INSERT INTO allmessages (your_id, user_id, object, message) VALUES (?, ?, ?, ?)";
        
        // Prepare the statement
        if ($stmt = $conn->prepare($sql)) {
            // Bind parameters
            $stmt->bind_param("ssss", $your_id, $user_id, $object, $message);

            // Execute the statement
            if ($stmt->execute()) {
                echo "<script type='text/javascript'>alert('Message sent successfully.');</script>";
            } else {
                echo "<p>Error: " . $stmt->error . "</p>";
            }

            // Close the statement
            $stmt->close();
        } else {
            echo "<p>Error preparing the SQL statement: " . $conn->error . "</p>";
        }
    }
}

// Close the connection after form submission
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Message Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="Studenpage.css">
    <style>
        .form-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            margin-left: 500px;
            margin-top: 50px;
            max-width: 400px;
        }
        .form-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        textarea {
            resize: vertical;
            height: 100px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .message {
            margin-top: 20px;
            text-align: center;
        }
    </style>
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
                <li><a href="Studentsendmassages.php"class="active">Send Massages</a></li>
                <li><a href="StudentSupport.php">Support</a></li>
                <li><a href="studentprofile.php">Profile</a></li>
             

           </ul>
       </nav>
   </header>







<div class="form-container">
    <h2>Send Message</h2>
    <form action="#" method="post">
        <label for="your_id">Your ID:</label>
        <input type="text" id="your_id" name="your_id" value="<?php echo htmlspecialchars($registration_id); ?>" readonly>

        <label for="send_id">Send ID:</label>
        <input type="text" id="send_id" name="send_id" required>

        <label for="object">Object:</label>
        <input type="text" id="object" name="object" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" required></textarea>

        <input type="submit" value="Send Message">
    </form>
</div>

</body>
</html>
