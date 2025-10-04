<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.rtl.min.css">
    <title>Sport Schedule</title>
    <style>

        .container88{
            background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 80%;
    margin-top: 50px;
    margin-left: 450px;
    max-width: 900px;
        }


        table {
            width: 500px;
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
            width: 600px;
        }
        .search-container input, .search-container select, .search-container button {
            padding: 10px;
            margin: 5px;
        }
        .delete {
            color: #fff;
            background-color: #dc3545;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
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
        <a href="viewsportscheduule.php"class="Active">View Sport Schedule</a>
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



<div class="container88">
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
include 'config.php'; 


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $delete_sql = "DELETE FROM Sport_schedule WHERE id = $delete_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "<script type='text/javascript'>alert('Sport schedule deleted successfully');</script>";
    } else {
        echo "<p>Error deleting record: " . $conn->error . "</p>";
    }
}

$day = isset($_GET['day']) ? $_GET['day'] : '';
$sport = isset($_GET['sport']) ? $_GET['sport'] : '';
$teacher = isset($_GET['teacher']) ? $_GET['teacher'] : '';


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
                <th>Updated At</th>
                <th>Action</th>
            </tr>";
    
  
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['date']}</td>
                <td>{$row['day']}</td>
                <td>{$row['teacher_name']}</td>
                <td>{$row['time_from']}</td>
                <td>{$row['time_to']}</td>
                <td>{$row['Sport']}</td>
                <td>{$row['venue']}</td>
                <td>{$row['updated_at']}</td>
                <td>
                    <form method='POST' action=''>
                        <input type='hidden' name='delete_id' value='{$row['id']}'>
                        <button type='submit' class='delete'>Delete</button>
                    </form>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}


$conn->close();
?>

</div>

</body>
</html>
