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
        <a href="SendAnnoucement.php"class="Active">Send Announcements</a>
        <a href="AnnoucementView.php">Announcements</a>
        <a href="Addtimetable.php">Add Time Table</a>
        <a href="AddSportShedule.php">Add Sport Schedule</a>
        <a href="viewsportscheduule.php">View Sport Schedule</a>
        <a href="Addextratt.php">Add Extra Class TimeTable</a>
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


 
<!-- *********************************************************************** Announcements Add *************************************************** -->
<?php
include 'config.php';


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["Object"], $_POST["message"])) {
  
    $Object = trim($_POST["Object"]);
    $message = trim($_POST["message"]);

    
    $stmt = $conn->prepare("INSERT INTO announcements (Object, message) VALUES (?, ?)");
    
    $stmt->bind_param("ss", $Object, $message);

 
    if ($stmt->execute()) {
        echo "<script type='text/javascript'>alert('Announcement successfully Send!');</script>";
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }


    $stmt->close();
}


$conn->close();
?>

<div class="container2 " id="announcement">
    <h2>Send Announcement</h2>
    <form action="#" method="POST">
        <label for="Object">Object:</label>
        <input type="text" id="Object" name="Object" placeholder="Enter Object" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" placeholder="Enter your message" required></textarea>

        <button class="btn" type="submit">Send Announcement</button>
    </form>
</div>


<!-- *********************************************************************** Announcements Add *************************************************** -->




</body>
</html> 

