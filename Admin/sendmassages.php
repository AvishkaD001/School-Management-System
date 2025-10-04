<?php

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $user_id = $_POST['user_id'];
    $object = $_POST['object'];
    $message = $_POST['message'];

    
    if (!preg_match("/^(SID|TID)-\d+$/", $user_id)) {
        echo "<p>Please enter a valid user ID (e.g., SID-000000 or TID-000000).</p>";
    } elseif (empty($object) || empty($message)) {
        echo "<p>Please fill in all fields.</p>";
    } else {
      
        $sql = "INSERT INTO allmessages (user_id, object, message) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $user_id, $object, $message);

     
        if ($stmt->execute()) {
            echo "<p>Message sent successfully.</p>";
        } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Send Message Form</title>
    <style>
      
        .form-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .form-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        textarea {
            resize: vertical;
            height: 100px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .message {
            margin-top: 20px;
            text-align: center;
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
        <a href="viewsportscheduule.php">View Sport Schedule</a>
        <a href="Addextratt.php">Add Extra Class TimeTable</a>
        <a href="ViewExtraclass.php">View Extra Class TimeTable</a>
        <a href="StudentExam.php">Student Exam</a>
        <a href="AddEvent.php">Add Events</a>
        <a href="Viewevent.php">View Events</a>
        <a href="sendmassages.php"class="Active">Contact</a>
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




<div class="form-container">
    <h2>Send Message</h2>
    <form action="#" method="post">
        <label for="user_id">User ID:</label>
        <input type="text" id="user_id" name="user_id" required pattern="^(SID|TID)-\d+$" title="Please enter a valid user ID (e.g., SID-207833 or TID-811552).">

        <label for="object">Object:</label>
        <input type="text" id="object" name="object" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" required></textarea>

        <input type="submit" value="Send Message">
    </form>
</div>

</body>
</html>
