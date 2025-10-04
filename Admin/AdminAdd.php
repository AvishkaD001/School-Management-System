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
        <a href="AdminAdd.php"class="Active">Admin add</a>
        <a href="StudentView.php" >Student View</a>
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




<!-- *********************************************************************** Add Admin *************************************************** -->
<?php
if (isset($_POST['Addadmin'])) {
    include 'Config.php'; // Ensure Config.php establishes the $conn variable for the database connection

    // Sanitize and retrieve form data
    $email = filter_var(trim($_POST['emails']), FILTER_SANITIZE_EMAIL);
    $password = filter_var(trim($_POST['passwords']), FILTER_SANITIZE_EMAIL);

    // Validate the email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script type='text/javascript'>alert('Invalid email format.');</script>";
        exit();
    }

    // Prepared statement to insert data into admin table without hashing the password
    $stmt = $conn->prepare("INSERT INTO admin (email, password) VALUES (?, ?)");

    if ($stmt === false) {
        echo "<script type='text/javascript'>alert('Error preparing the statement.');</script>";
        error_log("Error: " . $conn->error);
        exit();
    }

    // Bind parameters to the prepared statement
    $stmt->bind_param("ss", $email, $password);

    // Execute the query and check for success
    if ($stmt->execute()) {
        echo "<script type='text/javascript'>alert('New Admin Added Successfully');</script>";
    } else {
        echo "<script type='text/javascript'>alert('Error: Could not add admin. Please try again.');</script>";
        error_log("Error: " . $stmt->error); // Log the error for debugging
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}

?>



<div class="adminlogin" id="adminadd">
    <h1>Admin Add</h1>
    <p>Admin can access your web, be careful!</p>
    <form action="#" method="POST"> <!-- Send data to PHP script -->
        <input type="email" name="emails" placeholder="Email" required>
        <input type="password" name="passwords" placeholder="Password" required>
        <div class="link">
            <button type="submit" name="Addadmin" class="add">Add</button>
        </div>
    </form>
</div>

<!-- *********************************************************************** Add Admin *************************************************** -->


</body>
</html> 

