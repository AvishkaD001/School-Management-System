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
        <a href="Studentadd.php"class="Active">Student add</a>
        <a href="AdminAdd.php">Admin add</a>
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


<!-- *********************************************************************** Add Student *************************************************** -->
<?php
include 'config.php';

$conn = mysqli_connect('localhost', 'root', '', 'SchoolManagement');
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['AddStudent'])) {
 


    $name = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
    $birthday = mysqli_real_escape_string($conn, trim($_POST['birthday'] ?? ''));
    $emails = mysqli_real_escape_string($conn, trim($_POST['emails'] ?? ''));
    $number = mysqli_real_escape_string($conn, trim($_POST['mobilenumber'] ?? ''));
    $Gender = mysqli_real_escape_string($conn, trim($_POST['Gender'] ?? ''));
    $parentname = mysqli_real_escape_string($conn, trim($_POST['parentname'] ?? ''));
    $parentid = mysqli_real_escape_string($conn, trim($_POST['parentid'] ?? ''));
    $Address = mysqli_real_escape_string($conn, trim($_POST['Address'] ?? ''));
    $City = mysqli_real_escape_string($conn, trim($_POST['City'] ?? ''));
    $Grade = mysqli_real_escape_string($conn, trim($_POST['Grade'] ?? ''));
    $sregistration_id = mysqli_real_escape_string($conn, trim($_POST['sregistration_id'] ?? ''));
    $spassword = mysqli_real_escape_string($conn, trim($_POST['spassword'] ?? ''));


 

    try {
        
        $stmt = $conn->prepare(
            "INSERT INTO students 
            (full_name, dob, email, mobile_number, gender, parent_name, parent_id, address, city, grade, registration_id, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt === false) {
            throw new Exception("Failed to prepare the SQL statement: " . $conn->error);
        }

       
        $stmt->bind_param(
            "ssssssssssss",
            $name,
            $birthday,
            $emails,
            $number,
            $Gender,
            $parentname,
            $parentid,
            $Address,
            $City,
            $Grade,
            $sregistration_id,
            $spassword
        );


        if ($stmt->execute()) {
            echo "<script>alert('New student added successfully.');</script>";
        } else {
            throw new Exception("Error executing the query: " . $stmt->error);
        }
    } catch (Exception $e) {

        echo "<pre>Error: " . $e->getMessage() . "</pre>";
        error_log($e->getMessage());
    } finally {
 
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($conn)) {
            $conn->close();
        }
    }
}
?>






<div class="allform">

<div id="studentadd" class="container">
    <header>Students Add</header>
    <form action="#"  method="POST">
        <div class="form first">
            <div class="details personal">
                <span class="title">Personal Details</span>
                <div class="fields">
                    <div class="input-field">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="Enter your name" required>
                    </div>
                    <div class="input-field">
                        <label>Date of Birth</label>
                        <input type="date" name="birthday" required>
                    </div>
                    <div class="input-field">
                        <label>Email</label>
                        <input type="email" name="emails" placeholder="Enter your email" required>
                    </div>
                    <div class="input-field">
                        <label>Mobile Number</label>
                        <input type="tel" name="mobilenumber" placeholder="Enter mobile number" required>
                    </div>
                    <div class="input-field">
                        <label>Gender</label>
                        <select name="Gender" required>
                            <option disabled selected>Select gender</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Others</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <label>Parents Name</label>
                        <input type="text" name="parentname" placeholder="Enter parent's name" required>
                    </div>
                    <div class="input-field">
                        <label>Parent ID Number</label>
                        <input type="text" name="parentid" placeholder="Enter parent ID number" required>
                    </div>
                 
                    <div class="input-field">
                        <label>Address</label>
                        <input type="text" name="Address" placeholder="Enter Your Address" required>
                    </div>
                    <div class="input-field">
                        <label>City</label>
                        <input type="text" name="City" placeholder="Enter City" required>
                    </div>
                    <div class="input-field">
                        <label>Grade</label>
                        <select name="Grade" required>
                            <option disabled selected>Select Class</option>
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
                    <div class="input-field">
                        <label>Student Registration ID</label>
                        <input type="text" name="sregistration_id" id="sregistration-id"  placeholder="Generated ID" readonly required>
                    </div>
                    <div class="input-field">
                        <label>Password</label>
                        <input type="text" name="spassword" id="spassword" placeholder="Generated Password" readonly required>
                    </div>
                </div>
                        <button type="button" id="sgenerate-btn" class="generateBtn">
                            <span class="btnText">Generate ID & Password</span>
                        </button>
                        <button type="submit" name="AddStudent" class="nextBtn">
                    <span class="btnText">Add</span>
                        </button>
            </div>
        </div>
    </form>
</div>
</div>

<!-- *********************************************************************** Add Student *************************************************** -->



</body>
</html> 

