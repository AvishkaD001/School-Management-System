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

// Fetch all marks grouped by student_registration_id
$sql = "SELECT student_registration_id, Student_name,
               GROUP_CONCAT(DISTINCT maths ORDER BY id DESC) AS maths,
               GROUP_CONCAT(DISTINCT science ORDER BY id DESC) AS science,
               GROUP_CONCAT(DISTINCT information_technology ORDER BY id DESC) AS information_technology,
               GROUP_CONCAT(DISTINCT buddhism ORDER BY id DESC) AS buddhism,
               GROUP_CONCAT(DISTINCT english ORDER BY id DESC) AS english
        FROM smarks
        GROUP BY student_registration_id";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="Studenpage.css">
    <title>School Management System</title>
    <style>
        .student-container {
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
        }
        .student-container h3 {
            color: #007BFF;
        }
        .subject {
            margin-bottom: 10px;
        }
        .actions {
            margin-left: 20px;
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
                <li><a href="Teachertimetableshow.php">TimeTables</a></li>
                <li><a href="teachereventsview.php">Events</a></li>
                <li><a href="AddMarks.php">Add Marks</a></li>
                <li><a href="ViewMarks.php"class="active">View Marks</a></li>
                <li><a href="Teachesmassages.php">Messages</a></li>
                <li><a href="teacherAnnoucement.php">Announcements</a></li>
                <li><a href="TeacherSuuport.php">Support</a></li>
                <li><a href="Teachersendmassages.php">Send Messages</a></li>
                <li><a href="Teacherprofile.php">Profile</a></li>
            </ul>
        </nav>
    </header>
<div class="container">
    <h1>Exam Marks</h1>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($student_data = $result->fetch_assoc()): ?>
            <div class="student-container">
                <h3>Registration ID: <?php echo htmlspecialchars($student_data['student_registration_id']); ?></h3>
                <h3>Student Name: <?php echo htmlspecialchars($student_data['Student_name']); ?></h3>

                <?php 
                $subjects = ['maths', 'science', 'information_technology', 'buddhism', 'english'];
                foreach ($subjects as $subject): 
                    $marks = explode(',', $student_data[$subject]);
                    $latest_mark = end($marks);  // Get the latest mark
                ?>
                    <div class="subject">
                        <label><?php echo ucfirst(str_replace('_', ' ', $subject)); ?></label>
                        <div class="actions">
                            <p>Marks: <?php echo ($latest_mark === NULL || $latest_mark === '') ? 'N/A' : htmlspecialchars($latest_mark); ?></p>
                            <p>Grade: <?php echo getGrade($latest_mark); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No marks available for any students.</p>
    <?php endif; ?>
</div>

</body>
</html>
