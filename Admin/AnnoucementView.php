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
        <a href="StudentView.php" >Student View</a>
        <a href="Staffview.php">Staff View</a>
        <a href="AdminView.php">Admin View</a>
        <a href="SendAnnoucement.php">Send Announcements</a>
        <a href="AnnoucementView.php"class="Active">Announcements</a>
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


<!-- *********************************************************************** Announcements View *************************************************** -->

<div class="container10 " id="Announcementsview">
    <h2>View Announcements</h2>
 
    <?php
    include 'config.php';

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'], $_POST['edit_id'], $_POST['edit_object'], $_POST['edit_message'])) {
        $edit_id = intval($_POST['edit_id']);
        $edit_object = $conn->real_escape_string(trim($_POST['edit_object']));
        $edit_message = $conn->real_escape_string(trim($_POST['edit_message']));

        $update_sql = "UPDATE announcements SET Object='$edit_object', message='$edit_message' WHERE id=$edit_id";

        if ($conn->query($update_sql) === TRUE) {
            echo "<script type='text/javascript'>alert('Announcement updated successfully!');</script>";
        } else {
            echo "<script type='text/javascript'>alert('Error updating announcement:'); . $conn->error . </script>";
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


 



</body>
</html> 

