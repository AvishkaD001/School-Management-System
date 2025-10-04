<?php
include 'config.php';


$teacher = null;
$id = null;


if (isset($_GET['id'])) {
    $id = $_GET['id'];


    $sql = "SELECT * FROM teachers WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $teacher = $result->fetch_assoc();
    $stmt->close();
}


if (isset($_POST['update']) && $id !== null) {
    $name = $_POST['name'];
    $birthday = $_POST['birthday'];
    $email = $_POST['email'];
    $mobile_number = $_POST['mobile_number'];
    $gender = $_POST['gender'];
    $nic_number = $_POST['nic_number'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $subject = $_POST['subject'];
    $class = $_POST['class'];


    $sql = "UPDATE teachers SET 
            full_name = ?, dob = ?, email = ?, mobile_number = ?, gender = ?, 
            nic = ?, address = ?, city = ?, subject = ?, class = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssi",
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
        $id
    );

    if ($stmt->execute()) {
        echo "<script type='text/javascript'>alert('Teacher updated successfully');</script>";
        header("Location: Staffview.php");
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Edit.css">
    <title>Edit Teacher</title>
</head>
<body>
    <div class="container3" id="editTeacher">
        <h1>Edit Teacher</h1>
        <form method="POST">
            <div class="allforms">
                <div class="form-group">
                    <label for="editName">Name:</label>
                    <input type="text" name="name" value="<?php echo isset($teacher['full_name']) ? htmlspecialchars($teacher['full_name']) : ''; ?>" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <label for="editBirthday">Birthday:</label>
                    <input type="date" name="birthday" value="<?php echo isset($teacher['dob']) ? htmlspecialchars($teacher['dob']) : ''; ?>" placeholder="Birthday" required>
                </div>

                <div class="form-group">
                    <label for="editEmail">Email:</label>
                    <input type="email" name="email" value="<?php echo isset($teacher['email']) ? htmlspecialchars($teacher['email']) : ''; ?>" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <label for="editMobileNumber">Mobile Number:</label>
                    <input type="text" name="mobile_number" value="<?php echo isset($teacher['mobile_number']) ? htmlspecialchars($teacher['mobile_number']) : ''; ?>" placeholder="Mobile Number" required>
                </div>

                <div class="form-group">
                    <label for="editGender">Gender:</label>
                    <input type="text" name="gender" value="<?php echo isset($teacher['gender']) ? htmlspecialchars($teacher['gender']) : ''; ?>" placeholder="Gender" required>
                </div>

                <div class="form-group">
                    <label for="editNic">NIC:</label>
                    <input type="text" name="nic_number" value="<?php echo isset($teacher['nic']) ? htmlspecialchars($teacher['nic']) : ''; ?>" placeholder="NIC Number" required>
                </div>

                <div class="form-group">
                    <label for="editAddress">Address:</label>
                    <input type="text" name="address" value="<?php echo isset($teacher['address']) ? htmlspecialchars($teacher['address']) : ''; ?>" placeholder="Address" required>
                </div>

                <div class="form-group">
                    <label for="editCity">City:</label>
                    <input type="text" name="city" value="<?php echo isset($teacher['city']) ? htmlspecialchars($teacher['city']) : ''; ?>" placeholder="City" required>
                </div>

                <div class="form-group">
                    <label for="editSubject">Subject:</label>
                    <input type="text" name="subject" value="<?php echo isset($teacher['subject']) ? htmlspecialchars($teacher['subject']) : ''; ?>" placeholder="Subject" required>
                </div>

                <div class="form-group">
                    <label for="editClass">Class:</label>
                    <input type="text" name="class" value="<?php echo isset($teacher['class']) ? htmlspecialchars($teacher['class']) : ''; ?>" placeholder="Class" required>
                </div>

                <button type="submit" name="update">Update</button>
            </div>
        </form>
    </div>
</body>
</html>
