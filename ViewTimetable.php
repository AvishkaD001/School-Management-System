<?php
include 'config.php';

// Start the session to retrieve the logged-in student's grade
session_start();

if (isset($_SESSION['grade'])) {
    // Get the grade from the session
    $student_grade = $_SESSION['grade'];

    // Fetch the timetable for the logged-in student's grade
    $sql = "SELECT * FROM timetable WHERE grade = '$student_grade' ";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch timetable data and store it in an array
        $timetable_data = [];
        while ($row = $result->fetch_assoc()) {
            $timetable_data[] = $row;
        }
    } else {
        echo "No timetable found for your grade.";
    }
} else {
    echo "Please log in to view your timetable.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <link rel="stylesheet" href="Studenpage.css">
  <title>Your Timetable</title>
</head>
<style>
    /* General Styles */
body {
  font-family: 'Arial', sans-serif;
  background-color: #f4f6f9;
  margin: 0;
  padding: 0;
  color: #333;
}

.container {
  max-width: 1200px;
  margin: 50px auto;
  padding: 30px;
  background-color: #ffffff;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

h1 {
  text-align: center;
  font-size: 32px;
  color: #007bff;
  margin-bottom: 30px;
}

h1::after {
  content: '';
  display: block;
  width: 60px;
  height: 3px;
  background-color: #007bff;
  margin: 15px auto 0;
}

/* Table Styles */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  font-size: 14px;
}

thead {
  background-color: #007bff;
  color: #ffffff;
}

th, td {
  padding: 12px 15px;
  text-align: center;
  border: 1px solid #e0e0e0;
  font-size: 16px;
}

th {
  font-weight: bold;
}

td {
  background-color: #f9f9f9;
  vertical-align: middle;
}

td input {
  width: 90%;
  padding: 8px;
  font-size: 14px;
  border: 1px solid #ddd;
  border-radius: 4px;
  transition: border-color 0.3s ease;
}

td input:focus {
  outline: none;
  border-color: #007bff;
}

/* Rowspan Styles for Day */
td[rowspan] {
  background-color: #e9f5ff;
  font-weight: bold;
  text-transform: uppercase;
}

/* Button Styles */
.submit-btn {
  width: 100%;
  padding: 14px;
  background-color: #007bff;
  color: white;
  font-size: 18px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  transition: background-color 0.3s ease;
  margin-top: 30px;
}

.submit-btn:hover {
  background-color: #0056b3;
}

/* Form Styles for Timetable */
form {
  margin-bottom: 30px;
}

.form-group {
  margin-bottom: 20px;
}

label {
  font-size: 16px;
  font-weight: bold;
  color: #333;
  display: block;
  margin-bottom: 10px;
}

select, input[type="date"], input[type="text"], input[type="time"] {
  width: 100%;
  padding: 12px;
  font-size: 14px;
  border: 1px solid #ddd;
  border-radius: 6px;
  background-color: #f9f9f9;
  transition: border-color 0.3s ease;
}

select:focus, input[type="text"]:focus, input[type="date"]:focus, input[type="time"]:focus {
  border-color: #007bff;
  outline: none;
}

/* Responsive Design */
@media (max-width: 768px) {
  .container {
    padding: 20px;
  }

  table {
    font-size: 12px;
  }

  td input {
    font-size: 12px;
  }

  .submit-btn {
    font-size: 16px;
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
                <li><a href="ViewTimetable.php"class="active">Time table</a></li>
                <li><a href="extraclasstt.php">Classes</a></li>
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
    <h1>Your Weekly Timetable</h1>
    
    <?php if (isset($timetable_data) && count($timetable_data) > 0): ?>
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
          <?php
          // Group the timetable data by day
          $current_day = '';
          foreach ($timetable_data as $row) {
              // Display the day only once for each group of lessons
              if ($current_day != $row['day']) {
                  $current_day = $row['day'];
                  echo "<tr>
                          <td rowspan='5'>{$row['day']}</td>
                          <td>{$row['subject']}</td>
                          <td>{$row['time_from']}</td>
                          <td>{$row['time_to']}</td>
                          <td>{$row['teacher_name']}</td>
                        </tr>";
              } else {
                  echo "<tr>
                          <td>{$row['subject']}</td>
                          <td>{$row['time_from']}</td>
                          <td>{$row['time_to']}</td>
                          <td>{$row['teacher_name']}</td>
                        </tr>";
              }
          }
          ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No timetable available for your grade.</p>
    <?php endif; ?>
  </div>
</body>
</html>
