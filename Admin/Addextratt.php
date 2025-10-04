<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.rtl.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="Student.js" defer></script>
    <script src="Teacher.js" defer></script>
    <script src="Admin.js" defer></script>
</head>
<body>


<!-- *******************************************side bar********************* -->
<div class="adminpage">
    <div class="sidenav">
    <a href="#" class="logo">LOGO</a>
        <a href="#">Dashboard</a>
        <a href="addteacher.php">Teacher add</a>
        <a href="Studentadd.php">Student add</a>
        <a href="AdminAdd.php">Admin add</a>
        <a href="StudentView.php" >Student View</a>
        <a href="Staffview.php">Staff View</a>
        <a href="AdminView.php">Admin View</a>
        <a href="SendAnnoucement.php">Send Announcements</a>
        <a href="AnnoucementView.php">Announcements</a>
        <a href="Addtimetable.php">Add Time Table</a>
        <a href="AddSportShedule.php">Add Sport Schedule</a>
        <a href="viewsportscheduule.php">View Sport Schedule</a>
        <a href="Addextratt.php"class="Active">Add Extra Class TimeTable</a>
        <a href="ViewExtraclass.php">View Extra Class TimeTable</a>
        <a href="StudentExam.php">Student Exam</a>
        <a href="AddEvent.php">Add Events</a>
        <a href="Viewevent.php">View Events</a>
        <a href="sendmassages.php">Contact</a>
        <a href="Studentmassages.php">Student Massages</a>
        <a href="teachermassages.php">Teachers Massages</a>

        <form action="logout.php" method="post">
            <button class="btn_logout" type="submit" onclick="return confirmLogout();" >Log Out</button>
        </form>

        <script>
function confirmLogout() {
    return confirm("Are you sure you want to log out?");
}
</script>
    </div>

    <div class="main-content">
        <h1>School Management System</h1>
        <h2>Admin Panel</h2>
    </div>  
</div>
<!-- *******************************************side bar********************* -->




 <!-- ***********************************************************************Add extra class TT *************************************************** -->

 <?php
include 'config.php';

// Check if the form is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate form input
    $date = isset($_POST['date']) ? $_POST['date'] : '';
    $day = isset($_POST['day']) ? $_POST['day'] : '';
    $teacher = isset($_POST['teacher']) ? $_POST['teacher'] : '';
    $time_from = isset($_POST['time_from']) ? $_POST['time_from'] : '';
    $time_to = isset($_POST['time_to']) ? $_POST['time_to'] : '';
    $subject = isset($_POST['subject']) ? $_POST['subject'] : '';
    $grade = isset($_POST['grade']) ? $_POST['grade'] : '';
    $venue = isset($_POST['venue']) ? $_POST['venue'] : '';

    // Validate input fields are not empty
    if (empty($date) || empty($day) || empty($teacher) || empty($time_from) || empty($time_to) || empty($subject) || empty($grade) || empty($venue)) {
        echo "All fields are required.";
    } else {
        // Insert data into the database
        $sql = "INSERT INTO extra_class_schedule (date, day, teacher_name, time_from, time_to, subject, grade, venue) 
                VALUES ('$date', '$day', '$teacher', '$time_from', '$time_to', '$subject', '$grade', '$venue')";

        if ($conn->query($sql) === TRUE) {
            echo "<script type='text/javascript'>alert('Class successfully added!');</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    // Close database connection
    $conn->close();
}
?>

<div class="form-container " id="extraclassTT">
    <h2>Extra Class Schedule</h2>
    <form action="" method="POST">
        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" required>
        </div>
        <div class="form-group">
            <label for="day">Day</label>
            <select id="day" name="day" required>
                <option value="">Select Day</option>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
                <option value="Saturday">Saturday</option>
                <option value="Sunday">Sunday</option>
            </select>
        </div>
        <div class="form-group">
            <label for="teacher">Teacher Name</label>
            <input type="text" id="teacher" name="teacher" required>
        </div>
        <div class="form-group">
            <label for="time_from">Time From</label>
            <input type="time" id="time_from" name="time_from" required>
        </div>
        <div class="form-group">
            <label for="time_to">Time To</label>
            <input type="time" id="time_to" name="time_to" required>
        </div>
        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" required>
        </div>
        <div class="form-group">
            <label>Grade</label>
            <select name="grade" required>
                <option disabled selected>Select Class</option>
                <option disabled>Grade 10</option>
                <option>10A</option>
                <option>10B</option>
                <option>10C</option>
                <option>10D</option>
                <option disabled>Grade 11</option>
                <option>11A</option>
                <option>11B</option>
                <option>11C</option>
                <option>11D</option>
                <option disabled>Grade 12</option>
                <option>Maths 12A</option>
                <option>Maths 12B</option>
                <option>Science 12A</option>
                <option>Science 12B</option>
                <option>Tec 12A</option>
                <option>Tec 12B</option>
            </select>
        </div>
        <div class="form-group">
            <label for="venue">Venue</label>
            <input type="text" id="venue" name="venue" required>
        </div>
        <div class="form-group">
            <button type="submit">Submit</button>
        </div>
    </form>
</div>


 <!-- ***********************************************************************Add extra class TT *************************************************** -->





</body>
</html> 

