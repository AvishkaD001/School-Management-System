<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Studenpage.css">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.rtl.min.css">
    <title>Extra Class Schedule</title>
    <style>
       
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            margin-top: 50px;
            max-width: 800px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #dee2e6;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .message {
            text-align: center;
            font-size: 18px;
            color: #6c757d;
        }
    </style>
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
                <li><a href="extraclasstt.php"class="active">Classes</a></li>
                <li><a href="Exam.php">Exams</a></li>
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



    <div class="container">
        <?php
        include 'config.php';
        session_start();

        // Assume student's grade is stored in session
        $student_grade = $_SESSION['grade'];  // Example: '10A
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch schedule for the student's grade
        $sql = "SELECT * FROM extra_class_schedule WHERE grade = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $student_grade);
        $stmt->execute();
        $result = $stmt->get_result();

        // Display the schedule
        if ($result->num_rows > 0) {
            echo "<h2>Extra Class Schedule for Grade: $student_grade</h2>";
            echo "<table>
                    <tr>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Teacher</th>
                        <th>Time From</th>
                        <th>Time To</th>
                        <th>Subject</th>
                        <th>Venue</th>
                    </tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['date']}</td>
                        <td>{$row['day']}</td>
                        <td>{$row['teacher_name']}</td>
                        <td>{$row['time_from']}</td>
                        <td>{$row['time_to']}</td>
                        <td>{$row['subject']}</td>
                        <td>{$row['venue']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='message'>No extra classes scheduled for your grade.</div>";
        }

        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
