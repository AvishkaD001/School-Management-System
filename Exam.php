<?php
include 'Config.php';

// Assuming session is started and registration_id is stored in session after login
session_start();

// Retrieve the logged-in student's registration_id from the session
if (isset($_SESSION['registration_id'])) {
    $student_id = $_SESSION['registration_id'];
} else {
    die("No student is logged in.");
}

$grades = []; // Default empty array for grades

// SQL query to fetch data for the logged-in student
$sql = "SELECT semester, subject1, subject2, subject3, subject4, subject5 FROM exam_results WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

// Store the results in the $grades array
while ($row = $result->fetch_assoc()) {
    $grades[$row['semester']] = [
        'Maths' => $row['subject1'],
        'Science' => $row['subject2'],
        'Information Technology' => $row['subject3'],
        'Buddhism' => $row['subject4'],
        'English' => $row['subject5']
    ];
}

$stmt->close();
$conn->close();

// All available semesters
$semesters = ['Semester 1', 'Semester 2', 'Semester 3'];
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
                <li><a href="studentmarks.php">Marks</a></li>
                <li><a href="ViewTimetable.php">Time table</a></li>
                <li><a href="extraclasstt.php">Classes</a></li>
                <li><a href="Exam.php"class="active">Exams</a></li>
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

    <div class="container mt-4">
        <h1>Exam Grades</h1>


        <?php foreach ($semesters as $semester): ?>
            <div class="semester">
                <h3><?php echo $semester; ?></h3>
                <div class="subjects">
                    <?php
                    // Check if the semester exists in the grades array
                    $semester_data = $grades[$semester] ?? [
                        'Maths' => 'Not Yet',
                        'Science' => 'Not Yet',
                        'Information Technology' => 'Not Yet',
                        'Buddhism' => 'Not Yet',
                        'English' => 'Not Yet'
                    ];

                    foreach ($semester_data as $subject => $status):
                        $btn_class = match ($status) {
                            'submitted' => 'btn-success',
                            'not-submitted' => 'btn-warning',
                            'absent' => 'btn-danger',
                            default => 'btn-secondary'
                        };
                    ?>
                        <div class="subject">
                            <label><?php echo $subject; ?></label>
                            <div class="actions">
                                <button class="btn <?php echo $btn_class; ?>">
                                    <?php echo ucfirst(str_replace('-', ' ', $status)); ?>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

</body>
</html>
