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
        <a href="StudentView.php"class="Active" >Student View</a>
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



<!-- *********************************************************************** Student List *************************************************** -->









<?php   
include 'config.php';



$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<div class="view2" id="studentlist">
<div class="container3">
        <div class="header">
            <h1>Student Information</h1>
        </div>

        <div class="search-container">
            <input type="text" id="search-bar" class="search-bar" placeholder="Search by any details..." onkeyup="searchStudent()">
        </div>

  
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="student" data-student="<?php echo strtolower($row['full_name'] . ' ' . $row['grade'] . ' ' . $row['email']); ?>">
                <div class="student-info">
                    <p><strong>Name:</strong> <?php echo $row['full_name']; ?></p>
                    <p><strong>Birthday:</strong> <?php echo $row['dob']; ?></p>
                    <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
                    <p><strong>Mobile Number:</strong> <?php echo $row['mobile_number']; ?></p>
                    <p><strong>Gender:</strong> <?php echo $row['gender']; ?></p>
                    <p><strong>NIC Number:</strong> <?php echo $row['parent_name']; ?></p>
                    <p><strong>Address:</strong> <?php echo $row['parent_id']; ?></p>
                    <p><strong>City:</strong> <?php echo $row['address']; ?></p>
                    <p><strong>Subject:</strong> <?php echo $row['city']; ?></p>
                    <p><strong>Class:</strong> <?php echo $row['grade']; ?></p>
                    <p><strong>Student Registration ID:</strong> <?php echo $row['registration_id']; ?></p>
                </div>
                <div class="actions">
                    <button class="edit" onclick="editStudent(<?php echo $row['id']; ?>)">Edit</button>
                    <button class="delete" onclick="deleteStudent(<?php echo $row['id']; ?>)">Delete</button>
                </div>
            </div>
        <?php } ?>
    </div>
    </div>



<!-- *********************************************************************** Student List *************************************************** -->



</body>
</html> 

