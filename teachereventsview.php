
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
                <li><a href="Teachertimetableshow.php">TimeTables</a></li>
                <li><a href="teachereventsview.php"class="active">Events</a></li>
                <li><a href="AddMarks.php">Add Marks</a></li>
                <li><a href="ViewMarks.php">View Marks</a></li>
                <li><a href="Teachesmassages.php">Messages</a></li>
                <li><a href="teacherAnnoucement.php">Announcements</a></li>
                <li><a href="TeacherSuuport.php">Support</a></li>
                <li><a href="Teachersendmassages.php">Send Messages</a></li>
                <li><a href="Teacherprofile.php">Profile</a></li>
              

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