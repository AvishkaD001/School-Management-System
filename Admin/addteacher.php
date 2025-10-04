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
        <a href="addteacher.php"class="Active">Teacher add</a>
        <a href="Studentadd.php">Student add</a>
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



<!-- *********************************************************************** Add Teacher *************************************************** -->

<?php

if (isset($_POST['addteacher'])) {
    include 'Config.php';

    // Sanitize and validate input data
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $dob = mysqli_real_escape_string($conn, trim($_POST['dob']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $mobile_number = mysqli_real_escape_string($conn, trim($_POST['mobile_number']));
    $gender = mysqli_real_escape_string($conn, trim($_POST['gender']));
    $nic = mysqli_real_escape_string($conn, trim($_POST['nic']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $class = mysqli_real_escape_string($conn, trim($_POST['class']));
    $registration_id = mysqli_real_escape_string($conn, trim($_POST['registration_id']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    
    // Hash the password for security
   

    // Validate required fields
    if (empty($full_name) || empty($dob) || empty($email) || empty($mobile_number) || empty($password)) {
        echo "<script type='text/javascript'>alert('Please fill in all required fields.');</script>";
        exit;
    }

    try {
        // Prepared statement to insert data
        $stmt = $conn->prepare("INSERT INTO teachers (full_name, dob, email, mobile_number, gender, nic, address, city, subject, class, registration_id, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt === false) {
            throw new Exception("Failed to prepare the SQL statement: " . $conn->error);
        }

        // Bind parameters
        $stmt->bind_param(
            "ssssssssssss",
            $full_name,
            $dob,
            $email,
            $mobile_number,
            $gender,
            $nic,
            $address,
            $city,
            $subject,
            $class,
            $registration_id,
            $password
        );

        // Execute the statement
        if ($stmt->execute()) {
            echo "<script type='text/javascript'>alert('New Teacher Added Successfully');</script>";
        } else {
            throw new Exception("Error: Could not add teacher. " . $stmt->error);
        }
    } catch (Exception $e) {
        error_log($e->getMessage());
        echo "<script type='text/javascript'>alert('An error occurred while adding the teacher. Please try again later.');</script>";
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
<!-- Teacher Add Section -->
<div id="teachers" class="container">
    <header>Teacher Add</header>
    <form action="#"  method="POST">
        <div class="form first">
            <div class="details personal">
                <span class="title">Personal Details</span>
                <div class="fields">
                    <div class="input-field">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="Enter your name" required>
                    </div>
                    <div class="input-field">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" required>
                    </div>
                    <div class="input-field">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="input-field">
                        <label>Mobile Number</label>
                        <input type="tel" name="mobile_number" placeholder="Enter mobile number" required>
                    </div>
                    <div class="input-field">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option disabled selected>Select gender</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Others</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <label>ID Number</label>
                        <input type="text" name="nic" placeholder="Enter Your NIC" required>
                    </div>
                    <div class="input-field">
                        <label>Address</label>
                        <input type="text" name="address" placeholder="Enter Your Address" required>
                    </div>
                    <div class="input-field">
                        <label>City</label>
                        <input type="text" name="city" placeholder="Enter City" required>
                    </div>
                    <div class="input-field">
                        <label>Subject</label>
                        <select name="subject" required>
                            <option disabled selected>Select Subject</option>
                            <option>Maths</option>
                            <option>Science</option>
                            <option>Information Technology</option>
                            <option>Buddhism</option>
                            <option>English</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <label>Class</label>
                        <select name="class" required>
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
                        <label>Teacher Registration ID</label>
                        <input type="text" name="registration_id" id="registration-id"  placeholder="Generated ID" readonly required>
                    </div>
                    <div class="input-field">
                        <label>Password</label>
                        <input type="text" name="password" id="password" placeholder="Generated Password" readonly required>
                    </div>
                </div>
                        <button type="button" id="generate-btn" class="generateBtn">
                            <span class="btnText">Generate ID & Password</span>
                        </button>
                        <button type="submit" name="addteacher" class="nextBtn">
                    <span class="btnText">Add</span>
                        </button>
            </div>
        </div>
    </form>
</div>


<!-- *********************************************************************** Add Teacher *************************************************** -->


</body>
</html> 

