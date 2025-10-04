<?php
session_start();
include 'config.php';

// Function to determine grade based on the marks
function getGrade($marks) {
    if ($marks === NULL || $marks === '') {
        return 'N/A';
    }

    if ($marks < 40) {
        return 'W';
    } elseif ($marks >= 40 && $marks < 50) {
        return 'S';
    } elseif ($marks >= 50 && $marks < 60) {
        return 'C';
    } elseif ($marks >= 60 && $marks < 75) {
        return 'B';
    } elseif ($marks >= 75 && $marks < 85) {
        return 'A';
    } elseif ($marks >= 85) {
        return 'A+';
    }
}

// Check if 'registration_id' is set in the session
if (isset($_SESSION['registration_id'])) {
    $id = $_SESSION['registration_id'];

    // Fetch all records for the student based on the student_registration_id
    $sql = "SELECT * FROM smarks WHERE student_registration_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id); // Use "s" because student_registration_id is varchar
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Fetch all rows into an array
    $students = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="Studenpage.css">
    <title>School Management System</title>
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">
            <a href="#">Logo</a>
        </div>
        <ul class="nav-links">
        <li><a href="#">Dashboard</a></li>
                <li><a href="studentmarks.php"class="active">Marks</a></li>
                <li><a href="ViewTimetable.php">Time table</a></li>
                <li><a href="extraclasstt.php">Classes</a></li>
                <li><a href="Exam.php">Exams</a></li>
                <li><a href="Sportschedule.php">Sport Shedule</a></li>
                <li><a href="studentAnnoucement.php">Announcements</a></li>
                <li><a href="Studentviewevents.php">Events</a></li>
                <li><a href="studentmassages.php">Massages</a></li>
                <li><a href="Studentsendmassages.php">Send Massages</a></li>
                <li><a href="StudentSupport.php">Support</a></li>
                <li><a href="studentprofile.php">Profile</a></li>
        </ul>
    </nav>
</header>

<div>
    <h1>Exam Marks</h1>
    <div class="all">
        <div class="semester">
            <h3>Marks</h3>
            <div class="subjects">
                <?php if (!empty($students)): ?>
                    <?php 
                    // Initialize an array to store the latest available marks for each subject
                    $marks = [
                        'maths' => NULL,
                        'science' => NULL,
                        'information_technology' => NULL,
                        'buddhism' => NULL,
                        'english' => NULL
                    ];

                    // Loop through all records for the student and store the latest marks
                    foreach ($students as $student) {
                        foreach ($marks as $subject => &$value) {
                            // If a mark exists and it's not already set (it could be NULL or 'N/A')
                            if ($student[$subject] !== NULL && $student[$subject] !== '') {
                                $value = $student[$subject];
                            }
                        }
                    }
                    ?>
                    <div class="subject">
                        <label>Registration ID: <?php echo htmlspecialchars($students[0]['student_registration_id']); ?></label>
                    </div>

                    <div class="subject">
                        <label>Maths</label>
                        <div class="actions">
                            <p>Marks: <?php echo ($marks['maths'] === NULL) ? 'N/A' : htmlspecialchars($marks['maths']); ?></p>
                            <p>Grade: <?php echo getGrade($marks['maths']); ?></p>
                        </div>
                    </div>

                    <div class="subject">
                        <label>Science</label>
                        <div class="actions">
                            <p>Marks: <?php echo ($marks['science'] === NULL) ? 'N/A' : htmlspecialchars($marks['science']); ?></p>
                            <p>Grade: <?php echo getGrade($marks['science']); ?></p>
                        </div>
                    </div>

                    <div class="subject">
                        <label>Information Technology</label>
                        <div class="actions">
                            <p>Marks: <?php echo ($marks['information_technology'] === NULL) ? 'N/A' : htmlspecialchars($marks['information_technology']); ?></p>
                            <p>Grade: <?php echo getGrade($marks['information_technology']); ?></p>
                        </div>
                    </div>

                    <div class="subject">
                        <label>Buddhism</label>
                        <div class="actions">
                            <p>Marks: <?php echo ($marks['buddhism'] === NULL) ? 'N/A' : htmlspecialchars($marks['buddhism']); ?></p>
                            <p>Grade: <?php echo getGrade($marks['buddhism']); ?></p>
                        </div>
                    </div>

                    <div class="subject">
                        <label>English</label>
                        <div class="actions">
                            <p>Marks: <?php echo ($marks['english'] === NULL) ? 'N/A' : htmlspecialchars($marks['english']); ?></p>
                            <p>Grade: <?php echo getGrade($marks['english']); ?></p>
                        </div>
                    </div>

                <?php else: ?>
                    <p>No marks available for this student.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
