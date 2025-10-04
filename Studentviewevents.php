
<?php
include 'config.php'; // Include the database connection

// Fetch events from the database
$sql = "SELECT * FROM events";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="Studenpage.css">
    <title>Schoo Management System</title>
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
                <li><a href="Studentviewevents.php"class="active">Events</a></li>
                <li><a href="studentmassages.php">Massages</a></li>
                <li><a href="Studentsendmassages.php">Send Massages</a></li>
                <li><a href="StudentSupport.php">Support</a></li>
                <li><a href="studentprofile.php">Profile</a></li>
              

            </ul>
        </nav>
    </header>


    



<div class="hidden" id="events">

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
                    
                  </div>";
        }
    } else {
        echo "<p class='no-events'>No events found.</p>";
    }
    ?>
</div>
</div>




</body>
</html>