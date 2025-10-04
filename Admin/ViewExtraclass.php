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
        <a href="ViewExtraclass.php"class="Active">View Extra Class TimeTable</a>
        <a href="StudentExam.php">Student Exam</a>
        <a href="AddEvent.php">Add Events</a>
        <a href="Viewevent.php">View Events</a>
        <a href="sendmassages.php">Contact</a>
        <a href="Studentmassages.php">Student Massages</a>
        <a href="teachermassages.php">Teachers Massages</a>

        <form action="logout.php" method="post">
            <button class="btn_logout" type="submit" onclick="return confirmLogout();" >Log Out</button>
        </form>
    </div>

    <div class="main-content">
        <h1>School Management System</h1>
        <h2>Admin Panel</h2>
    </div>  
</div>
<!-- *******************************************side bar********************* -->
 
<!-- ***********************************************************************viewextratt *************************************************** -->
<div class="container55" id="extrattview">
    <form method="GET" action="" class="search-form">
        <input type="text" name="search_grade" placeholder="Search by Grade">
        <input type="text" name="search_teacher" placeholder="Search by Teacher Name">
        <input type="text" name="search_subject" placeholder="Search by Subject">
        <select name="search_day">
            <option value="">Select Day</option>
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
            <option value="Sunday">Sunday</option>
        </select>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <?php
    include 'config.php';

    if (isset($_GET['delete_id'])) {
        $delete_id = $_GET['delete_id'];

        $delete_sql = "DELETE FROM extra_class_schedule WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $delete_id);
        $delete_stmt->execute();
        $delete_stmt->close();
    }

    $search_grade = $_GET['search_grade'] ?? '';
    $search_teacher = $_GET['search_teacher'] ?? '';
    $search_subject = $_GET['search_subject'] ?? '';
    $search_day = $_GET['search_day'] ?? '';

    $sql = "SELECT * FROM extra_class_schedule WHERE 
            (grade LIKE ? OR ? = '') AND
            (teacher_name LIKE ? OR ? = '') AND
            (subject LIKE ? OR ? = '') AND
            (day LIKE ? OR ? = '')
            ORDER BY grade, date";

    $stmt = $conn->prepare($sql);
    $search_grade = "%$search_grade%";
    $search_teacher = "%$search_teacher%";
    $search_subject = "%$search_subject%";
    $search_day = "%$search_day%";
    $stmt->bind_param("ssssssss", $search_grade, $search_grade, $search_teacher, $search_teacher, $search_subject, $search_subject, $search_day, $search_day);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<h2>All Extra Class Schedules</h2>";
        echo "<table class='table table-striped'>
                <tr>
                    <th>Grade</th>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Teacher</th>
                    <th>Time From</th>
                    <th>Time To</th>
                    <th>Subject</th>
                    <th>Venue</th>
                    <th>Action</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['grade']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['day']}</td>
                    <td>{$row['teacher_name']}</td>
                    <td>{$row['time_from']}</td>
                    <td>{$row['time_to']}</td>
                    <td>{$row['subject']}</td>
                    <td>{$row['venue']}</td>
                    <td><a href='?delete_id={$row['id']}' class='delete btn btn-danger'>Delete</a></td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='message'>No extra classes scheduled.</div>";
    }

    $stmt->close();
    $conn->close();
    ?>
</div>

<script>
function confirmLogout() {
    return confirm("Are you sure you want to log out?");
}
</script>
<!-- ***********************************************************************viewextratt *************************************************** -->

</body>
</html>
