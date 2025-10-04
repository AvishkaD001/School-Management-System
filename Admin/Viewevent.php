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
        <a href="StudentExam.php">Student Exam</a>
        <a href="AddEvent.php">Add Events</a>
        <a href="Viewevent.php"class="Active">View Events</a>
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



<!-- *********************************************************************** view event *************************************************** -->



<?php
include 'config.php'; 


$sql = "SELECT * FROM events";
$result = $conn->query($sql);

?>

<div  id="events">

<div class="container6" >

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='card'>
                    <div class='card-header'>" . htmlspecialchars($row['event_name']) . "</div>
                    <div class='card-body'>
                        <div><strong>Date:</strong> " . htmlspecialchars($row['event_date']) . "</div>
                        <div><strong>Start Time:</strong> " . htmlspecialchars($row['event_time_start']) . "</div>
                        <div><strong>End Time:</strong> " . htmlspecialchars($row['event_time_end']) . "</div>
                        <div><strong>Venue:</strong> " . htmlspecialchars($row['event_venue']) . "</div>
                        <div><strong>Description:</strong> " . htmlspecialchars($row['event_description']) . "</div>
                    </div>
                    <div class='card-actions'>
                        <a href='edit_event.php?id=" . htmlspecialchars($row['id']) . "'>Edit</a>
                        <a href='edelete.php?id=" . htmlspecialchars($row['id']) . "'>Delete</a>
                    </div>
                  </div>";
        }
    } else {
        echo "<p class='no-events'>No events found.</p>";
    }
    ?>
</div>
</div>


<!-- ***********************************************************************view event *************************************************** -->




</body>
</html> 

