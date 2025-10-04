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
<style>
    /* General container styling */
    .container10 {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Header styling */
    h2 {
        text-align: center;
        color: #333;
        font-size: 2em;
        margin-bottom: 30px;
    }

    /* Announcement styling */
    .announcement {
        background-color: #fff;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .announcement h3 {
        font-size: 1.5em;
        color: #007bff;
        margin-bottom: 10px;
    }

    .announcement p {
        font-size: 1em;
        line-height: 1.6;
        color: #555;
    }

    .timestamp {
        font-size: 0.9em;
        color: #888;
        margin-top: 10px;
        text-align: right;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .container10 {
            padding: 15px;
        }

        .announcement {
            padding: 15px;
        }
    }
</style>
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
                <li><a href="studentAnnoucement.php"class="active">Announcements</a></li>
                <li><a href="Studentviewevents.php">Events</a></li>
                <li><a href="studentmassages.php">Massages</a></li>
                <li><a href="Studentsendmassages.php">Send Massages</a></li>
                <li><a href="StudentSupport.php">Support</a></li>
                <li><a href="studentprofile.php">Profile</a></li>
            
            </ul>
        </nav>
    </header>



<!-- *********************************************************************** Announcements View *************************************************** -->

<div class="container10" id="Announcementsview">
    <h2>View Announcements</h2>
    <!-- Announcements will be dynamically generated here -->
    <?php
    include 'config.php';

    // Fetch Announcements
    $sql = "SELECT * FROM announcements ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="announcement">';
            echo '<h3>' . htmlspecialchars($row['Object']) . '</h3>';
            echo '<p>' . nl2br(htmlspecialchars($row['message'])) . '</p>';
            echo '<div class="timestamp">Posted on: ' . date('Y-m-d H:i A', strtotime($row['created_at'])) . '</div>';
            echo '</div>';
        }
    } else {
        echo '<p>No announcements available.</p>';
    }

    $conn->close();
    ?>
</div>


<!-- *********************************************************************** Announcements View *************************************************** -->








</body>
</html>