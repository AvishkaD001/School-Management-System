<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="Admin.css">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.rtl.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="Student.js" defer></script>
    <script src="Teacher.js" defer></script>
    <script src="Admin.js" defer></script>
</head>
<body>

<script>
    function showSection(section) {
        // Hide all sections
        document.getElementById("teachers").classList.add("hidden");
        document.getElementById("studentadd").classList.add("hidden");
        document.getElementById("adminadd").classList.add("hidden");
        document.getElementById("studentlist").classList.add("hidden");
        document.getElementById("teacherlist").classList.add("hidden");
        document.getElementById("adminlist").classList.add("hidden");
        document.getElementById("announcement").classList.add("hidden");
        document.getElementById("Announcementsview").classList.add("hidden");
        document.getElementById("addtimetable").classList.add("hidden");
        document.getElementById("eventadd").classList.add("hidden");
        document.getElementById("events").classList.add("hidden");
        document.getElementById("studentexam").classList.add("hidden");
        document.getElementById("extraclassTT").classList.add("hidden");
        document.getElementById("extrattview").classList.add("hidden");

        
        
        // Show the selected section
        document.getElementById(section).classList.remove("hidden");
    }
</script>

<div class="adminpage">
    <div class="sidenav">
        <a href="#" class="logo">LOGO</a>
        <a href="#">Dashboard</a>
        <a href="javascript:void(0);" onclick="showSection('teachers')">Teacher add</a>
        <a href="javascript:void(0);" onclick="showSection('studentadd')">Student add</a>
        <a href="javascript:void(0);" onclick="showSection('adminadd')">Admin add</a>
        <a href="javascript:void(0);" onclick="showSection('studentlist')">Student View</a>
        <a href="javascript:void(0);" onclick="showSection('teacherlist')">Staff View</a>
        <a href="javascript:void(0);" onclick="showSection('adminlist')">Admin View</a>
        <a href="javascript:void(0);" onclick="showSection('announcement')">Send Announcements</a>
        <a href="javascript:void(0);" onclick="showSection('Announcementsview')">Announcements</a>
        <a href="javascript:void(0);" onclick="showSection('addtimetable')">Add Time Table</a>
        <a href="javascript:void(0);" onclick="showSection('extraclassTT')">Add Extra Class TimeTable</a>
        <a href="javascript:void(0);" onclick="showSection('extrattview')">View Extra Class TimeTable</a>
        <a href="javascript:void(0);" onclick="showSection('studentexam')">Student Exam</a>
        <a href="javascript:void(0);" onclick="showSection('eventadd')">Add Events</a>
        <a href="javascript:void(0);" onclick="showSection('events')">View Events</a>
        <a href="#">Contact</a>

        <form action="logout.php" method="post">
            <button class="btn_logout" type="submit">Log Out</button>
        </form>
    </div>

    <div class="main-content">
        <h1>School Management System</h1>
        <h2>Admin Panel</h2>
        <h6>admin@gmail.com</h6>
        
    </div>
</div>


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
<div id="teachers" class="container hidden">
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


<!-- *********************************************************************** Add Student *************************************************** -->
<?php
include 'config.php';

// Establish database connection
$conn = mysqli_connect('localhost', 'root', '', 'SchoolManagement');
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if the form data is submitted
if (isset($_POST['AddStudent'])) {
 

    // Sanitize and validate input data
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
        // Prepared statement to insert data
        $stmt = $conn->prepare(
            "INSERT INTO students 
            (full_name, dob, email, mobile_number, gender, parent_name, parent_id, address, city, grade, registration_id, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt === false) {
            throw new Exception("Failed to prepare the SQL statement: " . $conn->error);
        }

        // Bind parameters to the prepared statement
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

        // Execute the query
        if ($stmt->execute()) {
            echo "<script>alert('New student added successfully.');</script>";
        } else {
            throw new Exception("Error executing the query: " . $stmt->error);
        }
    } catch (Exception $e) {
        // Debugging: Display error message
        echo "<pre>Error: " . $e->getMessage() . "</pre>";
        error_log($e->getMessage());
    } finally {
        // Close the statement and connection
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($conn)) {
            $conn->close();
        }
    }
}
?>







<!-- Student Add Section -->
<div id="studentadd" class="container hidden">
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



<div class="adminlogin hidden" id="adminadd">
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

<!-- *********************************************************************** Student List *************************************************** -->









<?php   
include 'config.php';


// Fetch teachers
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<div class="view2 hidden" id="studentlist">
<div class="container3">
        <div class="header">
            <h1>Admin Information</h1>
        </div>

        <div class="search-container">
            <input type="text" id="search-bar" class="search-bar" placeholder="Search by any details..." onkeyup="searchStudent()">
        </div>

        <!-- Teachers List -->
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


<!-- *********************************************************************** Teacher List *************************************************** -->

<?php   
include 'config.php';


// Fetch teachers
$sql = "SELECT * FROM teachers";
$result = $conn->query($sql);
?>

<div class="view2 hidden" id="teacherlist">
<div class="container3">
        <div class="header">
            <h1>Teacher Information</h1>
        </div>

        <div class="search-container">
            <input type="text" id="search-bar2" class="search-bar" placeholder="Search by any details..." onkeyup="searchteachers()">
        </div>

        <!-- Teachers List -->
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="teacher" data-teacher="<?php echo strtolower($row['full_name'] . ' ' . $row['subject'] . ' ' . $row['email']); ?>">
                <div class="teacher-info">
                    <p><strong>Name:</strong> <?php echo $row['full_name']; ?></p>
                    <p><strong>Birthday:</strong> <?php echo $row['dob']; ?></p>
                    <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
                    <p><strong>Mobile Number:</strong> <?php echo $row['mobile_number']; ?></p>
                    <p><strong>Gender:</strong> <?php echo $row['gender']; ?></p>
                    <p><strong>NIC Number:</strong> <?php echo $row['nic']; ?></p>
                    <p><strong>Address:</strong> <?php echo $row['address']; ?></p>
                    <p><strong>City:</strong> <?php echo $row['city']; ?></p>
                    <p><strong>Subject:</strong> <?php echo $row['subject']; ?></p>
                    <p><strong>Class:</strong> <?php echo $row['class']; ?></p>
                    <p><strong>Teacher Registration ID:</strong> <?php echo $row['registration_id']; ?></p>
                </div>
                <div class="actions">
                    <button class="edit" onclick="editTeacher(<?php echo $row['id']; ?>)">Edit</button>
                    <button class="delete" onclick="deleteTeacher(<?php echo $row['id']; ?>)">Delete</button>
                </div>
            </div>
        <?php } ?>
    </div>
    </div>

   



<!-- *********************************************************************** Teacher List *************************************************** -->

<!-- *********************************************************************** Admin List *************************************************** -->




<?php   
include 'config.php';


// Fetch teachers
$sql = "SELECT * FROM admin";
$result = $conn->query($sql);
?>

<div class="view2 hidden" id="adminlist">
<div class="container3">
        <div class="header">
            <h1>Admin Information</h1>
        </div>

        <div class="search-container">
            <input type="text" id="search-bar3" class="search-bar" placeholder="Search by any details..." onkeyup="searchadmin()">
        </div>

        <!-- Teachers List -->
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="admin" data-admin="<?php echo strtolower($row['id'] . ' ' . $row['email']); ?>">
                <div class="student-info">
                    <p><strong>ID:</strong> <?php echo $row['id']; ?></p>
                    <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
                    <p><strong>Password:</strong> <?php echo $row['password']; ?></p>
         
                </div>
                <div class="actions">
                    <button class="edit" onclick="editadmin(<?php echo $row['id']; ?>)">Edit</button>
                    <button class="delete" onclick="deleteadmin(<?php echo $row['id']; ?>)">Delete</button>
                </div>
            </div>
        <?php } ?>
    </div>
    </div>


<!-- *********************************************************************** Admin List *************************************************** -->
  
<!-- *********************************************************************** Announcements Add *************************************************** -->

<?php
include 'config.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["Object"], $_POST["message"])) {
    // Sanitize and retrieve form data
    $Object = $conn->real_escape_string(trim($_POST["Object"]));
    $message = $conn->real_escape_string(trim($_POST["message"]));

    // Insert the data into the database
    $sql = "INSERT INTO announcements (Object, message) VALUES ('$Object', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>alert('Announcement successfully added!');</script>";
    } else {
        echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
    }
}

// Close the database connection
$conn->close();
?>

<div class="container2 hidden" id="announcement">
    <h2>Send Announcement</h2>
    <form action="#" method="POST">
        <label for="Object">Object:</label>
        <input type="text" id="Object" name="Object" placeholder="Enter Object" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" placeholder="Enter your message" required></textarea>

        <button class="btn" type="submit">Send Announcement</button>
    </form>
</div>

<!-- *********************************************************************** Announcements Add *************************************************** -->


<!-- *********************************************************************** Announcements View *************************************************** -->

<div class="container10 hidden" id="Announcementsview">
    <h2>View Announcements</h2>
    <!-- Announcements will be dynamically generated here -->
    <?php
    include 'config.php';

    // Handle Update Request
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'], $_POST['edit_id'], $_POST['edit_object'], $_POST['edit_message'])) {
        $edit_id = intval($_POST['edit_id']);
        $edit_object = $conn->real_escape_string(trim($_POST['edit_object']));
        $edit_message = $conn->real_escape_string(trim($_POST['edit_message']));

        $update_sql = "UPDATE announcements SET Object='$edit_object', message='$edit_message' WHERE id=$edit_id";

        if ($conn->query($update_sql) === TRUE) {
            echo "<p style='color: green;'>Announcement updated successfully!</p>";
        } else {
            echo "<p style='color: red;'>Error updating announcement: " . $conn->error . "</p>";
        }
    }

    // Fetch Announcements
    $sql = "SELECT * FROM announcements ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="announcement">';
            echo '<h3>' . htmlspecialchars($row['Object']) . '</h3>';
            echo '<p>' . nl2br(htmlspecialchars($row['message'])) . '</p>';
            echo '<div class="timestamp">Posted on: ' . date('Y-m-d H:i A', strtotime($row['created_at'])) . '</div>';
            echo '<div class="buttons">';
            echo '<button class="edit-btn" onclick="openModal(' . $row['id'] . ', \'' . htmlspecialchars(addslashes($row['Object'])) . '\', \'' . htmlspecialchars(addslashes($row['message'])) . '\')">Edit</button>';
            echo '<a href="delete.php?id=' . $row['id'] . '" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this announcement?\')">Delete</a>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<p>No announcements available.</p>';
    }

    $conn->close();
    ?>
</div>

<!-- Edit Modal -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <h3>Edit Announcement</h3>
        <form method="POST" action="#">
            <input type="hidden" name="edit_id" id="editId">
            <label for="editObject">Object:</label>
            <input type="text" name="edit_object" id="editObject" required>
            <label for="editMessage">Message:</label>
            <textarea name="edit_message" id="editMessage" rows="5" required></textarea>
            <div class="buttons">
                <button type="submit" name="update" class="btn save">Save</button>
                <button type="button" class="btn cancel" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('editModal');
    const editIdInput = document.getElementById('editId');
    const editObjectInput = document.getElementById('editObject');
    const editMessageInput = document.getElementById('editMessage');

    function openModal(id, object, message) {
        editIdInput.value = id;
        editObjectInput.value = object;
        editMessageInput.value = message;
        modal.classList.add('active');
    }

    function closeModal() {
        modal.classList.remove('active');
    }
</script>

<!-- *********************************************************************** Announcements View *************************************************** -->



<!-- *********************************************************************** add event *************************************************** -->

<?php
include 'config.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize and retrieve form data
    $eventName = $conn->real_escape_string($_POST['eventName']);
    $eventDate = $conn->real_escape_string($_POST['eventDate']);
    $eventTimeStart = $conn->real_escape_string($_POST['eventTimeStart']);
    $eventTimeEnd = $conn->real_escape_string($_POST['eventTimeEnd']);
    $eventVenue = $conn->real_escape_string($_POST['eventVenue']);
    $eventDescription = $conn->real_escape_string($_POST['eventDescription']);

    // Insert the event data into the database
    $sql = "INSERT INTO events (event_name, event_date, event_time_start, event_time_end, event_venue, event_description)
            VALUES ('$eventName', '$eventDate', '$eventTimeStart', '$eventTimeEnd', '$eventVenue', '$eventDescription')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Event successfully added!');</script>";
    } else {
        echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
    }

    // Close the database connection
    $conn->close();
}
?>



<div class="container12 hidden" id="eventadd">
        <h2>Add Event</h2>
        <form action="#" method="POST">
            <label for="eventName">Event Name:</label>
            <input type="text" id="eventName" name="eventName" placeholder="Enter Event Name" required>
            
            <label for="eventDate">Event Date:</label>
            <input type="date" id="eventDate" name="eventDate" required>
            
            <label for="eventTimeStart">Event Time (Start):</label>
            <input type="time" id="eventTimeStart" name="eventTimeStart" required>

            <label for="eventTimeEnd">Event Time (End):</label>
            <input type="time" id="eventTimeEnd" name="eventTimeEnd" required>
            
            <label for="eventVenue">Event Venue:</label>
            <input type="text" id="eventVenue" name="eventVenue" placeholder="Enter Event Venue" required>
            
            <label for="eventDescription">Event Description:</label>
            <textarea id="eventDescription" name="eventDescription" rows="4" placeholder="Enter Event Description" required></textarea>
            
            <button type="submit" class="btn">Add Event</button>
        </form>
    </div>

<!-- *********************************************************************** Add event *************************************************** -->



<!-- *********************************************************************** view event *************************************************** -->



<?php
include 'config.php'; // Include the database connection

// Fetch events from the database
$sql = "SELECT * FROM events";
$result = $conn->query($sql);

?>

<div class="hidden" id="events">

<div class="container6" >

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='card'>
                    <div class='card-header'>" . htmlspecialchars($row['event_name']) . "</div>
                    <div class='card-body'>
                        <div><strong>Date:</strong> " . htmlspecialchars($row['event_date']) . "</div>
                        <div><strong>Start Time:</strong> " . htmlspecialchars($row['event_time_start']) . "</div>
                        <div><strong>End Time:</strong> " . htmlspecialchars($row['event_time_end']) . "</div>
                        <div><strong>Venue:</strong> " . htmlspecialchars($row['event_venue']) . "</div>
                        <div><strong>Description:</strong> " . htmlspecialchars($row['event_description']) . "</div>
                    </div>
                    <div class='card-actions'>
                        <a href='edit_event.php?id=" . htmlspecialchars($row['id']) . "'>Edit</a>
                        <a href='delete.php?id=" . htmlspecialchars($row['id']) . "'>Delete</a>
                    </div>
                  </div>";
        }
    } else {
        echo "<p class='no-events'>No events found.</p>";
    }
    ?>
</div>
</div>


<!-- ***********************************************************************view event *************************************************** -->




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

<div class="container15 hidden" id="addtimetable">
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






 <!-- ***********************************************************************Add student exam *************************************************** -->
 
 




<?php
include 'Config.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collecting form data
    $student_id = $_POST['student-id'];
    $student_name = $_POST['student-name'];
    $semester = $_POST['gender']; // For Semester selection
    $subject1 = $_POST['subject1'];
    $subject2 = $_POST['subject2'];
    $subject3 = $_POST['subject3'];
    $subject4 = $_POST['subject4'];
    $subject5 = $_POST['subject5'];

    // SQL query to insert the data into the table
    $sql = "INSERT INTO exam_results (student_id, student_name, semester, subject1, subject2, subject3, subject4, subject5)
            VALUES ('$student_id', '$student_name', '$semester', '$subject1', '$subject2', '$subject3', '$subject4', '$subject5')";

    if ($conn->query($sql) === TRUE) {
        echo "Record successfully inserted";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>





 
 <div class="container20 hidden" id="studentexam">
        <h1>Exam Page</h1>
        <form method="POST">
            <label for="student-id">Student ID</label>
            <input type="text" id="student-id" name="student-id" required>

            <label for="student-name">Student Name</label>
            <input type="text" id="student-name" name="student-name" required>
            

            <div class="input-field">
                <label>Semester</label>
                <select name="gender" required>
                    <option disabled selected>Select Semester</option>
                    <option>Semester 1</option>
                    <option>Semester 2</option>
                    <option>Semester 3</option>
                </select>
            </div>
                    
            <div class="subject">
                <label for="subject1">Maths</label>
                <select id="subject1" name="subject1">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject2">Science</label>
                <select id="subject2" name="subject2">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject3">Information Technology</label>
                <select id="subject3" name="subject3">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject4">Buddhism</label>
                <select id="subject4" name="subject4">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <div class="subject">
                <label for="subject5">English</label>
                <select id="subject5" name="subject5">
                    <option disabled selected>Select</option>
                    <option value="submitted">Submitted</option>
                    <option value="not-submitted">Not Submitted</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>

 <!-- ***********************************************************************Add student exam *************************************************** -->








 <!-- ***********************************************************************Add extra class TT *************************************************** -->

 <?php
include 'config.php';

// Check if the form is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate form input
    $date = isset($_POST['date']) ? $_POST['date'] : '';
    $day = isset($_POST['day']) ? $_POST['day'] : '';
    $teacher = isset($_POST['teacher']) ? $_POST['teacher'] : '';
    $time_from = isset($_POST['time_from']) ? $_POST['time_from'] : '';
    $time_to = isset($_POST['time_to']) ? $_POST['time_to'] : '';
    $subject = isset($_POST['subject']) ? $_POST['subject'] : '';
    $grade = isset($_POST['grade']) ? $_POST['grade'] : '';
    $venue = isset($_POST['venue']) ? $_POST['venue'] : '';

    // Validate input fields are not empty
    if (empty($date) || empty($day) || empty($teacher) || empty($time_from) || empty($time_to) || empty($subject) || empty($grade) || empty($venue)) {
        echo "All fields are required.";
    } else {
        // Insert data into the database
        $sql = "INSERT INTO extra_class_schedule (date, day, teacher_name, time_from, time_to, subject, grade, venue) 
                VALUES ('$date', '$day', '$teacher', '$time_from', '$time_to', '$subject', '$grade', '$venue')";

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    // Close database connection
    $conn->close();
}
?>

<div class="form-container hidden" id="extraclassTT">
    <h2>Extra Class Schedule</h2>
    <form action="" method="POST">
        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" required>
        </div>
        <div class="form-group">
            <label for="day">Day</label>
            <select id="day" name="day" required>
                <option value="">Select Day</option>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
                <option value="Saturday">Saturday</option>
                <option value="Sunday">Sunday</option>
            </select>
        </div>
        <div class="form-group">
            <label for="teacher">Teacher Name</label>
            <input type="text" id="teacher" name="teacher" required>
        </div>
        <div class="form-group">
            <label for="time_from">Time From</label>
            <input type="time" id="time_from" name="time_from" required>
        </div>
        <div class="form-group">
            <label for="time_to">Time To</label>
            <input type="time" id="time_to" name="time_to" required>
        </div>
        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" required>
        </div>
        <div class="form-group">
            <label>Grade</label>
            <select name="grade" required>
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
        <div class="form-group">
            <label for="venue">Venue</label>
            <input type="text" id="venue" name="venue" required>
        </div>
        <div class="form-group">
            <button type="submit">Submit</button>
        </div>
    </form>
</div>


 <!-- ***********************************************************************Add extra class TT *************************************************** -->


<!-- ***********************************************************************viewextratt *************************************************** -->
 <div class="container55 hidden" id="extrattview">
    <?php
    include 'config.php';



    // Check if delete request is made
    if (isset($_GET['delete_id'])) {
        $delete_id = $_GET['delete_id'];

        // Prepare and execute delete query
        $delete_sql = "DELETE FROM extra_class_schedule WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $delete_id);
        $delete_stmt->execute();
        $delete_stmt->close();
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
                    <th>Action</th>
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
                    <td><a href='?delete_id={$row['id']}' class='delete-btn'>Delete</a></td>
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

<!-- ***********************************************************************viewextratt *************************************************** -->

</body>
</html> 

