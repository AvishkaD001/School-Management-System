<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Studenpage.css">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.rtl.min.css">
    <title>Sport Schedule</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
            text-align: left;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
        }
        table th {
            background-color: #007BFF;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        table tr:hover {
            background-color: #ddd;
        }
        h1 {
            color: #333;
        }
        .search-container {
            margin: 20px 0;
        }
        .search-container input, .search-container select, .search-container button {
            padding: 10px;
            margin: 5px;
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
                <li><a href="extraclasstt.php">Classes</a></li>
                <li><a href="Exam.php">Exams</a></li>
                <li><a href="Sportschedule.php"class="active">Sport Shedule</a></li>
                <li><a href="studentAnnoucement.php">Announcements</a></li>
                <li><a href="Studentviewevents.php">Events</a></li>
                <li><a href="studentmassages.php">Massages</a></li>
                <li><a href="Studentsendmassages.php">Send Massages</a></li>
                <li><a href="StudentSupport.php">Support</a></li>
                <li><a href="studentprofile.php">Profile</a></li>
        </ul>
    </nav>
</header>

<h1>Sport Schedule</h1>

<div class="search-container">
    <form action="" method="GET">
        <select name="day">
            <option value="">Select Day</option>
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
            <option value="Sunday">Sunday</option>
        </select>
        <input type="text" name="sport" placeholder="Search by Sport">
        <input type="text" name="teacher" placeholder="Search by Teacher">
        <button type="submit">Search</button>
    </form>
</div>

<?php
include 'config.php'; // Ensure this file contains the database connection setup

$day = isset($_GET['day']) ? $_GET['day'] : '';
$sport = isset($_GET['sport']) ? $_GET['sport'] : '';
$teacher = isset($_GET['teacher']) ? $_GET['teacher'] : '';

// SQL query to fetch filtered data from Sport_schedule
$sql = "SELECT * FROM Sport_schedule WHERE 1=1";
if ($day) {
    $sql .= " AND day = '$day'";
}
if ($sport) {
    $sql .= " AND Sport LIKE '%$sport%'";
}
if ($teacher) {
    $sql .= " AND teacher_name LIKE '%$teacher%'";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Date</th>
                <th>Day</th>
                <th>Teacher Name</th>
                <th>Time From</th>
                <th>Time To</th>
                <th>Sport</th>
                <th>Venue</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>";
    
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['date']}</td>
                <td>{$row['day']}</td>
                <td>{$row['teacher_name']}</td>
                <td>{$row['time_from']}</td>
                <td>{$row['time_to']}</td>
                <td>{$row['Sport']}</td>
                <td>{$row['venue']}</td>
                <td>{$row['created_at']}</td>
                <td>{$row['updated_at']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

// Close the database connection
$conn->close();
?>

</body>
</html>
