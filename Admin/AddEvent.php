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
        <a href="AddEvent.php"class="Active">Add Events</a>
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


<!-- *********************************************************************** add event *************************************************** -->
<?php
include 'config.php'; // Include the database connection

if (isset($_POST['Addevent'])) {
    // Sanitize and retrieve form data
    $eventName = $_POST['eventName'];
    $eventDate = $_POST['eventDate'];
    $eventTimeStart = $_POST['eventTimeStart'];
    $eventTimeEnd = $_POST['eventTimeEnd'];
    $eventVenue = $_POST['eventVenue'];
    $eventDescription = $_POST['eventDescription'];

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO events (event_name, event_date, event_time_start, event_time_end, event_venue, event_description)
                            VALUES (?, ?, ?, ?, ?, ?)");

    // Bind the parameters to the prepared statement
    $stmt->bind_param("ssssss", $eventName, $eventDate, $eventTimeStart, $eventTimeEnd, $eventVenue, $eventDescription);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Event successfully added!');</script>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    // Close the statement
    $stmt->close();

    // Close the database connection
    mysqli_close($conn);
}
?>

<div class="container12 " id="eventadd">
    <h2>Add Event</h2>
    <form action="#" method="POST">
        <label for="eventName">Event Name:</label>
        <input type="text" id="eventName" name="eventName" placeholder="Enter Event Name" required>
        
        <label for="eventDate">Event Date:</label>
        <input type="date" id="eventDate" name="eventDate" required>
        
        <label for="eventTimeStart">Event Time (Start):</label>
        <input type="time" id="eventTimeStart" name="eventTimeStart" required>

        <label for="eventTimeEnd">Event Time (End):</label>
        <input type="time" id="eventTimeEnd" name="eventTimeEnd" required>
        
        <label for="eventVenue">Event Venue:</label>
        <input type="text" id="eventVenue" name="eventVenue" placeholder="Enter Event Venue" required>
        
        <label for="eventDescription">Event Description:</label>
        <textarea id="eventDescription" name="eventDescription" rows="4" placeholder="Enter Event Description" required></textarea>
        
        <button type="submit" class="btn" name="Addevent">Add Event</button>
    </form>
</div>


<!-- *********************************************************************** Add event *************************************************** -->






</body>
</html> 

