<?php
include 'config.php';

// Start the session to retrieve the logged-in student's grade
session_start();

$student_grade = '';
$teacher_search = '';

// Check if a grade is entered
if (isset($_POST['grade'])) {
    $student_grade = $_POST['grade'];
}

// Check if a teacher name is being searched for
if (isset($_POST['teacher_search'])) {
    $teacher_search = $_POST['teacher_search'];
}

// Base SQL query to fetch timetable data
$sql = "SELECT * FROM timetable";

// If a grade is entered, filter by grade
if (!empty($student_grade)) {
    $sql .= " WHERE grade = '$student_grade'";
}

// If teacher search is set, add it to the query
if (!empty($teacher_search)) {
    $sql .= (strpos($sql, 'WHERE') !== false ? " AND" : " WHERE") . " teacher_name LIKE '%$teacher_search%'";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Fetch timetable data and store it in an array
    $timetable_data = [];
    while ($row = $result->fetch_assoc()) {
        $timetable_data[] = $row;
    }
} else {
    $timetable_data = [];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="Studenpage.css">
  <title>Your Timetable</title>
</head>
<style>
    /* General body styles */
body {
    background-color: #f8f9fa; /* Light background color */
    font-family: Arial, sans-serif; /* Font style */
}

/* Container styles */
.container {
    margin-top: 20px; /* Space above the container */
    padding: 20px; /* Padding inside the container */
    background-color: #ffffff; /* White background for the container */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
}

/* Heading styles */
h1 {
    color: #343a40; /* Dark color for headings */
    text-align: center; /* Centered heading */
}

/* Form styles */
.form-group {
    margin-bottom: 15px; /* Space between form groups */
}

/* Button styles */
.btn-primary {
    background-color: #007bff; /* Primary button color */
    border-color: #007bff; /* Border color */
}

.btn-primary:hover {
    background-color: #0056b3; /* Darker shade on hover */
    border-color: #0056b3; /* Darker border on hover */
}

/* Table styles */
.table {
    width: 100%; /* Full width */
    margin-top: 20px; /* Space above the table */
    border-collapse: collapse; /* Collapse borders */
}

.table th, .table td {
    padding: 12px; /* Padding inside table cells */
    text-align: left; /* Left align text */
    border: 1px solid #dee2e6; /* Light border */
}

.table th {
    background-color: #007bff; /* Header background color */
    color: white; /* Header text color */
}

.table tr:nth-child(even) {
    background-color: #f2f2f2; /* Zebra striping for even rows */
}

.table tr:hover {
    background-color: #e9ecef; /* Highlight row on hover */
}

/* Message styles */
p {
    text-align: center; /* Centered message */
    color: #6c757d; /* Gray color for messages */
}

/* Different colors for each grade */
.grade-10D {
    background-color: #e0f7fa; /* Light cyan */
}

.grade-Grade2 {
    background-color: #f8d7da; /* Light red */
}
</style>
<body>    <header>
       
       <nav class="navbar">
           <div class="logo">
               <a href="#">Logo</a>
           </div>
           <ul class="nav-links">
           <li><a href="#">Dashboard</a></li>
                <li><a href="Teachertimetableshow.php"class="active">TimeTables</a></li>
                <li><a href="teachereventsview.php">Events</a></li>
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

<div class="container">
    <h1>Time Tables</h1>
    
    <!-- Grade Search and Teacher Search Form -->
    <form method="POST" class="mb-4">
        <div class="form-group">
            <label for="grade">Search Grade:</label>
            <input type="text" id="grade" name="grade" class="form-control" placeholder="Enter Grade (e.g., 10D)" value="<?php echo htmlspecialchars($student_grade); ?>">
        </div>

        <div class="form-group">
            <label for="teacher_search">Search Teacher:</label>
            <input type="text" id="teacher_search" name="teacher_search" class="form-control" placeholder="Enter teacher name" value="<?php echo htmlspecialchars($teacher_search); ?>">
        </div>

        <button type="submit" class="btn btn-primary mt-3">Search</button>
    </form>

    <!-- Timetable Display for each grade -->
    <?php if (!empty($timetable_data)): ?>
        <?php
        // Group timetable data by grade
        $grades = [];
        foreach ($timetable_data as $row) {
            $grades[$row['grade']][] = $row;
        }

        // Display each grade's timetable in a separate container
        foreach ($grades as $grade => $rows):
            $grade_class = strtolower(str_replace(' ', '', $grade)); // To use grade name as class
        ?>
            <div class="container <?php echo 'grade-' . $grade_class; ?> mb-5">
                <h3>Timetable for <?php echo $grade; ?></h3>
                <table class="table table-bordered mt-4">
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
                        $current_day = '';
                        foreach ($rows as $row):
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
                        endforeach;
                        ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No timetable available for the selected grade or teacher.</p>
    <?php endif; ?>
</div>

</body>
</html>
