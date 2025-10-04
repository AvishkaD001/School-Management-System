

<?php
session_start();
include 'config.php';




if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];


    $sql = "SELECT * FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
}


if (isset($_POST['update']) && $id !== null) {

    $name = $_POST['studentFullName'];
    $birthday = $_POST['studentBirthday'];
    $email = $_POST['studentEmail'];
    $mobile_number = $_POST['studentPhone'];
    $gender = $_POST['studentGender'];
    $pname = $_POST['parentsname'];
    $nic_number = $_POST['parentId'];
    $address = $_POST['studentsAddress'];
    $city = $_POST['studentCity'];
    $grade = $_POST['studentGrade'];
    $pass = $_POST['studentpass'];

    $sql = "UPDATE students SET 
            full_name = ?, dob = ?, email = ?, mobile_number = ?, gender = ?, 
            parent_name = ?, parent_id = ?, address = ?, city = ?, grade = ?, password = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssi",
        $name,
        $birthday,
        $email,
        $mobile_number,
        $gender,
        $pname,
        $nic_number,
        $address,
        $city,
        $grade,
        $pass,
        $id
    );

    if ($stmt->execute()) {
        echo "<script type='text/javascript'>alert('students updated successfully');</script>";
        header("Location: studentprofile.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="Studenpage.css">
    <title>Schoo Management System</title>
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
                <li><a href="Sportschedule.php">Sport Shedule</a></li>
                <li><a href="studentAnnoucement.php">Announcements</a></li>
                <li><a href="Studentviewevents.php">Events</a></li>
                <li><a href="studentmassages.php">Massages</a></li>
                <li><a href="Studentsendmassages.php">Send Massages</a></li>
                <li><a href="StudentSupport.php">Support</a></li>
                <li><a href="studentprofile.php"class="active">Profile</a></li>

              

            </ul>
        </nav>
    </header>



<div class="all">
    <div class="profile-container">
        <h1>Student Profile</h1>

        <div class="profile-pic">
            <img id="profileImage" src="default-profile.png" alt="Profile Picture">
            <br>
            <input type="file" id="uploadPicture" style="display: none;">
            <button onclick="uploadImage()">Add/Change Picture</button>
            <button onclick="deleteImage()">Delete Picture</button>
        </div>
        <form action="#" method="POST">
        <div class="info-section">
            <label for="studentFullName">Full Name</label>
            <input type="text"  name="studentFullName" id="studentFullName" value="<?php echo isset($student['full_name']) ? $student['full_name'] : ''; ?>" disabled>

            <label for="studentGender">Gender</label>
            <input type="text" name="studentGender" id="studentGender" value="<?php echo isset($student['gender']) ? $student['gender'] : ''; ?>" disabled>

            <label for="studentBirthday">Birthday</label>
            <input type="date" name="studentBirthday" id="studentBirthday" value="<?php echo isset($student['dob']) ? $student['dob'] : ''; ?>" disabled>

            <label for="studentEmail">Email</label>
            <input type="email" name="studentEmail" id="studentEmail" value="<?php echo isset($student['email']) ? $student['email'] : ''; ?>" disabled>

            <label for="studentPhone">Phone</label>
            <input type="text" name="studentPhone" id="studentPhone" value="<?php echo isset($student['mobile_number']) ? $student['mobile_number'] : ''; ?>" disabled>

            <label for="parentName">Parent's Name</label>
            <input type="text" name="parentsname" id="parentName" value="<?php echo isset($student['parent_name']) ? $student['parent_name'] : ''; ?>" disabled>

            <label for="parentId">Parent's ID</label>
            <input type="text" name="parentId" id="parentId" value="<?php echo isset($student['parent_id']) ? $student['parent_id'] : ''; ?>" disabled>

            <label for="studentAddress">Address</label>
            <input type="text" name="studentsAddress" id="studentAddress" value="<?php echo isset($student['address']) ? $student['address'] : ''; ?>" disabled>

            <label for="studentCity">City</label>
            <input type="text" name="studentCity" id="studentCity" value="<?php echo isset($student['city']) ? $student['city'] : ''; ?>" disabled>

            <label for="studentGrade">Grade</label>
            <input type="text" name="studentGrade" id="studentGrade" value="<?php echo isset($student['grade']) ? $student['grade'] : ''; ?>" disabled>

            <label for="studentId">Student ID</label>
            <input type="text"  name="studentId" id="studentId" value="<?php echo isset($student['registration_id']) ? $student['registration_id'] : ''; ?>" disabled>

            <label for="studentPassword">Password</label>
            <input type="text" name="studentpass" id="studentPassword" value="<?php echo isset($student['password']) ? $student['password'] : ''; ?>" disabled>

           
        </div>

        <div class="actions">
        <button type="button" class="edit" onclick="enableEdit()">Edit</button>
        <button type="submit" name="update"class="save" disabled>Save</button>
        </div>
        </form>
      
    </div>
</div>




    <script>
        function uploadImage() {
            const uploadInput = document.getElementById('uploadPicture');
            uploadInput.click();
            uploadInput.onchange = () => {
                const file = uploadInput.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = () => {
                        document.getElementById('profileImage').src = reader.result;
                    };
                    reader.readAsDataURL(file);
                }
            };
        }

        function deleteImage() {
            document.getElementById('profileImage').src = 'default-profile.png';
        }

        function enableEdit() {
            document.getElementById('studentFullName').disabled = false;
            document.getElementById('studentGender').disabled = false;
            document.getElementById('studentBirthday').disabled = false;
            document.getElementById('studentEmail').disabled = false;
            document.getElementById('studentPhone').disabled = false;
            document.getElementById('parentName').disabled = false;
            document.getElementById('parentId').disabled = false;
            document.getElementById('studentAddress').disabled = false;
            document.getElementById('studentCity').disabled = false;
            document.getElementById('studentPassword').disabled = false;
            document.getElementById('studentGrade').disabled = false;
            document.querySelector('.save').disabled = false;
        }
    </script>


</body>
</html>