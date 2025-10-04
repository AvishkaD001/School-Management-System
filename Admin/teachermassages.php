<?php
include 'config.php';


$sql = "SELECT * FROM teachermessages";
$result = $conn->query($sql);


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reply_message'])) {
    $message_id = $_POST['message_id']; 
    $teacher_id = $_POST['teacher_id'];  
    $name = $_POST['name']; 
    $reply_message = $_POST['reply_message'];  

  
    $insert_sql = "INSERT INTO teacherreplies (message_id, teacher_id, name, reply_message, created_at) 
                   VALUES ('$message_id', '$teacher_id', '$name', '$reply_message', NOW())";

    if ($conn->query($insert_sql) === TRUE) {
        echo "<script>alert('Reply Sent!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}


if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

  
    $delete_sql = "DELETE FROM teachermessages WHERE id = $delete_id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Message deleted successfully!'); window.location.href='Teachermessages.php';</script>";
    } else {
        echo "<script>alert('Error deleting message: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Teacher Messages</title>
    <style>
        h3 {
            text-align: center;
            color: white;
            font-size: 2em;
            margin-bottom: 20px;
            margin-left: 200px;
            margin-top: 20px;
        }

        .message-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-left: 300px;
            padding: 20px;
        }

        .message-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        .message-card:hover {
            transform: scale(1.05);
        }

        .message-card h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #4CAF50;
        }

        .message-card p {
            font-size: 1em;
            color: #555;
            margin-bottom: 10px;
        }

        .message-card .details {
            font-size: 0.9em;
            color: #888;
        }

        .message-card .details span {
            font-weight: bold;
        }

        .message-card .message-content {
            margin-top: 10px;
            font-style: italic;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            border-left: 5px solid #4CAF50;
        }

        .message-card .message-content p {
            margin: 0;
        }

        /* Reply Form Styles */
        .reply-form {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 500px;
            margin-left: 700px;
        }

        .reply-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .reply-form input, .reply-form textarea {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }

        .reply-form input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        .reply-form input[type="submit"]:hover {
            background-color: #45a049;
        }

        .reply-btn {
            background-color:rgb(17, 100, 177);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
        }

        .delete {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
        }

        .delete:hover {
            background-color: #e53935;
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
        <a href="sendmassages.php">Contact</a>
        <a href="Studentmassages.php">Student Massages</a>
        <a href="teachermassages.php"class="Active">Teachers Massages</a>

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

    <h3>Teacher Messages</h3>

    <div class="message-container">
        <?php
        if ($result->num_rows > 0) {
      
            while ($row = $result->fetch_assoc()) {
                echo "<div class='message-card'>
                        <h2>" . $row["full_name"] . "</h2>
                        <div class='details'>
                            <p><span>Teacher ID:</span> " . $row["teacher_id"] . "</p>
                            <p><span>Subject:</span> " . $row["subject"] . "</p>
                            <p><span>Class:</span> " . $row["class"] . "</p>
                            <p><span>Purpose:</span> " . $row["purpose"] . "</p>
                            <p><span>Created At:</span> " . $row["created_at"] . "</p>
                        </div>
                        <div class='message-content'>
                            <p>" . $row["message"] . "</p>
                        </div>
                        <button class='reply-btn' onclick='showReplyForm(" . $row["id"] . ", \"" . $row["teacher_id"] . "\", \"" . $row["full_name"] . "\")'>Reply</button>
                        <a href='?delete_id=" . $row["id"] . "' onclick='return confirm(\"Are you sure you want to delete this message?\")'>
                            <button class='delete'>Delete</button>
                        </a>
                    </div>";
            }
        } else {
            echo "<p>No records found</p>";
        }

        $conn->close();
        ?>
    </div>

    <!-- Reply Form -->
    <div id="replyFormContainer" class="reply-form" style="display: none;">
        <h3>Reply to Teacher</h3>
        <form method="POST">
            <input type="hidden" id="message_id" name="message_id">
            <input type="hidden" id="teacher_id" name="teacher_id">
            <input type="hidden" id="name" name="name">
            <label for="reply_message">Your Reply</label>
            <textarea id="reply_message" name="reply_message" rows="4"></textarea>
            <input type="submit" value="Send Reply">
        </form>
    </div>

    <script>

        function showReplyForm(message_id, teacher_id, name) {
            document.getElementById('message_id').value = message_id;
            document.getElementById('teacher_id').value = teacher_id;
            document.getElementById('name').value = name;
            document.getElementById('replyFormContainer').style.display = 'block';
        }
    </script>
</body>
</html>
