

<?php
session_start();
include 'config.php';

if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];

    $sql = "SELECT * FROM teachers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $teacher = $result->fetch_assoc();
    $stmt->close();
}

if (isset($_POST['update']) && $id !== null) {

    $name = $_POST['teacherFullName'];
    $birthday = $_POST['teacherBirthday'];
    $email = $_POST['teacherEmail'];
    $mobile_number = $_POST['teacherPhone'];
    $gender = $_POST['teacherGender'];
    $nic_number = $_POST['NIC'];
    $address = $_POST['teacherAddress'];
    $city = $_POST['teacherCity'];
    $subject = $_POST['teacherSubject'];
    $class = $_POST['teacherClass'];
    $pass = $_POST['teacherPassword'];


    $sql = "UPDATE teachers SET 
            full_name = ?, dob = ?, email = ?, mobile_number = ?, gender = ?, 
            nic = ?, address = ?, city = ?, subject = ?, class = ?, password = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssi",
        $name,
        $birthday,
        $email,
        $mobile_number,
        $gender,
        $nic_number,
        $address,
        $city,
        $subject,
        $class,
        $pass,
        $id
    );

    if ($stmt->execute()) {
        echo "<script type='text/javascript'>alert('Teacher updated successfully');</script>";
        header("Location: Teacherprofile.php");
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
    <title>School Management System</title>
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">
            <a href="#">Logo</a>
        </div>
        <ul class="nav-links">
        <li><a href="#">Dashboard</a></li>
                <li><a href="Teachertimetableshow.php">TimeTables</a></li>
                <li><a href="teachereventsview.php">Events</a></li>
                <li><a href="AddMarks.php">Add Marks</a></li>
                <li><a href="ViewMarks.php">View Marks</a></li>
                <li><a href="Teachesmassages.php">Messages</a></li>
                <li><a href="teacherAnnoucement.php">Announcements</a></li>
                <li><a href="TeacherSuuport.php">Support</a></li>
                <li><a href="Teachersendmassages.php">Send Messages</a></li>
                <li><a href="Teacherprofile.php"class="active">Profile</a></li>
        </ul>
    </nav>
</header>

<div class="all">
    <div class="profile-container">
        <h1>Teacher Profile</h1>

        <div class="profile-pic">
            <img id="profileImage" src="default-profile.png" alt="Profile Picture">
            <br>
            <input type="file" id="uploadPicture" style="display: none;">
            <button onclick="uploadImage()">Add/Change Picture</button>
            <button onclick="deleteImage()">Delete Picture</button>
        </div>

        <form action="#" method="POST">
            <div class="info-section">
                <label for="teacherFullName">Full Name</label>
                <input type="text" name="teacherFullName" id="teacherFullName" value="<?php echo isset($teacher['full_name']) ? $teacher['full_name'] : ''; ?>" disabled>

                <label for="teacherBirthday">Birthday</label>
                <input type="date" name="teacherBirthday" id="teacherBirthday" value="<?php echo isset($teacher['dob']) ? $teacher['dob'] : ''; ?>" disabled>

                <label for="teacherEmail">Email</label>
                <input type="email" name="teacherEmail" id="teacherEmail" value="<?php echo isset($teacher['email']) ? $teacher['email'] : ''; ?>" disabled>

                <label for="teacherPhone">Phone</label>
                <input type="text" name="teacherPhone" id="teacherPhone" value="<?php echo isset($teacher['mobile_number']) ? $teacher['mobile_number'] : ''; ?>" disabled>

                <label for="teacherGender">Gender</label>
                <input type="text" name="teacherGender" id="teacherGender" value="<?php echo isset($teacher['gender']) ? $teacher['gender'] : ''; ?>" disabled>

                <label for="NIC">NIC</label>
                <input type="text" name="NIC" id="NIC" value="<?php echo isset($teacher['nic']) ? $teacher['nic'] : ''; ?>" disabled>

                <label for="teacherAddress">Address</label>
                <input type="text" name="teacherAddress" id="teacherAddress" value="<?php echo isset($teacher['address']) ? $teacher['address'] : ''; ?>" disabled>

                <label for="teacherCity">City</label>
                <input type="text" name="teacherCity" id="teacherCity" value="<?php echo isset($teacher['city']) ? $teacher['city'] : ''; ?>" disabled>

                <label for="teacherSubject">Subject</label>
                <input type="text" name="teacherSubject" id="teacherSubject" value="<?php echo isset($teacher['subject']) ? $teacher['subject'] : ''; ?>" disabled>

                <label for="teacherClass">Class</label>
                <input type="text" name="teacherClass" id="teacherClass" value="<?php echo isset($teacher['class']) ? $teacher['class'] : ''; ?>" disabled>

                <label for="studentId">Teacher ID</label>
                <input type="text" name="studentId" id="studentId" value="<?php echo isset($teacher['registration_id']) ? $teacher['registration_id'] : ''; ?>" disabled>

                <label for="teacherPassword">Password</label>
                <input type="text" name="teacherPassword" id="teacherPassword" value="<?php echo isset($teacher['password']) ? $teacher['password'] : ''; ?>" disabled>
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
        document.getElementById('teacherFullName').disabled = false;
        document.getElementById('teacherGender').disabled = false;
        document.getElementById('teacherBirthday').disabled = false;
        document.getElementById('teacherEmail').disabled = false;
        document.getElementById('teacherPhone').disabled = false;
        document.getElementById('NIC').disabled = false;
        document.getElementById('teacherAddress').disabled = false;
        document.getElementById('teacherCity').disabled = false;
        document.getElementById('teacherSubject').disabled = false;
        document.getElementById('teacherClass').disabled = false;
        document.getElementById('teacherPassword').disabled = false; 
        document.querySelector('.save').disabled = false;
    }
</script>

</body>
</html>