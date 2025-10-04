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
        <a href="Addextratt.php">Add Extra Class TimeTable</a>
        <a href="ViewExtraclass.php">View Extra Class TimeTable</a>
        <a href="StudentExam.php"class="Active">Student Exam</a>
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



 <!-- ***********************************************************************Add student exam *************************************************** -->
 
 




 <?php
include 'Config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST['student-id'];
    $student_name = $_POST['student-name'];
    $semester = $_POST['gender']; 
    $subject1 = $_POST['subject1'];
    $subject2 = $_POST['subject2'];
    $subject3 = $_POST['subject3'];
    $subject4 = $_POST['subject4'];
    $subject5 = $_POST['subject5'];

  
    $sql = "INSERT INTO exam_results (student_id, student_name, semester, subject1, subject2, subject3, subject4, subject5)
            VALUES ('$student_id', '$student_name', '$semester', '$subject1', '$subject2', '$subject3', '$subject4', '$subject5')";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>alert('EXAM info successfully Added');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>





 
 <div class="container20 " id="studentexam" >
        <h1>Exam Page</h1>
        <form method="POST">
            <label for="student-id">Student ID</label>
            <input type="text" id="student-id" name="student-id" required>

            <label for="student-name">Student Name</label>
            <input type="text" id="student-name" name="student-name" required>
            

            <div class="input-field">
                <label>Semester</label>
                <select name="gender" required>
                    <option disabled selected>Select Semester</option>
                    <option>Semester 1</option>
                    <option>Semester 2</option>
                    <option>Semester 3</option>
                </select>
            </div>
                    
            <div class="subject">
                <label for="subject1">Maths</label>
                <select id="subject1" name="subject1">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject2">Science</label>
                <select id="subject2" name="subject2">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject3">Information Technology</label>
                <select id="subject3" name="subject3">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject4">Buddhism</label>
                <select id="subject4" name="subject4">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject5">English</label>
                <select id="subject5" name="subject5">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>

 <!-- ***********************************************************************Add student exam *************************************************** -->



</body>
</html> 

