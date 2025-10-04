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
        <a href="Addtimetable.php"class="Active">Add Time Table</a>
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




<!-- ***********************************************************************Add Timetable *************************************************** -->


<?php
include 'config.php';

// Insert data into the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $grade = $_POST['grade'];  // Capture grade input
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

    foreach ($days as $day) {
        $date = $_POST[strtolower($day) . "-date-1"];
        for ($i = 1; $i <= 5; $i++) {
            $subject = $_POST[strtolower($day) . "-subject-" . $i];
            $time_from = $_POST[strtolower($day) . "-time-from-" . $i];
            $time_to = $_POST[strtolower($day) . "-time-to-" . $i];
            $teacher_name = $_POST[strtolower($day) . "-teacher-" . $i];

            $sql = "INSERT INTO timetable (day, date, subject, time_from, time_to, teacher_name, grade)
                    VALUES ('$day', '$date', '$subject', '$time_from', '$time_to', '$teacher_name', '$grade')";

            if ($conn->query($sql) !== TRUE) {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }

    echo "Timetable submitted successfully!";
}

$conn->close();
?>

<div class="container15 " id="addtimetable">
    <h1>Weekly Timetable</h1>
    <form action="#" method="post">
      <!-- Grade Selector -->
      <div class="form-group">
        <label for="grade">Select Grade:</label>
        <select name="grade" id="grade" required>
          <option value="">--Select Grade--</option>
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

      <table>
        <thead>
          <tr>
            <th>Day</th>
            <th>Subject</th>
            <th>Time (From)</th>
            <th>Time (To)</th>
            <th>Teacher Name</th>
          </tr>
        </thead>
        <tbody>
          <!-- Timetable rows for each day -->
          <?php
          $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
          $colors = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
          foreach ($days as $index => $day) {
              echo "<tr class='{$colors[$index]}'>
                      <td rowspan='5'>{$day} <br> <input type='date' name='" . strtolower($day) . "-date-1' required></td>";
              for ($i = 1; $i <= 5; $i++) {
                  if ($i > 1) echo "<tr class='{$colors[$index]}'>";
                  echo "<td><input type='text' name='" . strtolower($day) . "-subject-$i' placeholder='Enter subject' required></td>
                        <td><input type='time' name='" . strtolower($day) . "-time-from-$i' required></td>
                        <td><input type='time' name='" . strtolower($day) . "-time-to-$i' required></td>
                        <td><input type='text' name='" . strtolower($day) . "-teacher-$i' placeholder='Enter teacher name' required></td>
                    </tr>";
              }
          }
          ?>
        </tbody>
      </table>
      <button type="submit" class="submit-btn">Submit Timetable</button>
    </form>
  </div>

 <!-- ***********************************************************************Add Timetable *************************************************** -->



</body>
</html> 

