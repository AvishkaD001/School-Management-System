<?php
include 'config.php';


$student = null;
$id = null; 


if (isset($_GET['id'])) {
    $id = $_GET['id']; 


    $sql = "SELECT * FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); 
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close(); 
}

if (isset($_POST['update']) && isset($id)) {
   
    $name = trim($_POST['name']);
    $birthday = trim($_POST['birthday']);
    $email = trim($_POST['email']);
    $mobile_number = trim($_POST['mobile_number']);
    $gender = trim($_POST['gender']);
    $parent_name = trim($_POST['parent_name']);
    $parent_nic = trim($_POST['parent_nic']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $grade = trim($_POST['grade']);

    
    if (empty($name) || empty($birthday) || empty($email) || empty($mobile_number) || empty($gender)) {
        echo "<script>alert('Please fill in all required fields.');</script>";
    } else {
       
        $sql = "UPDATE students SET 
                full_name = ?, dob = ?, email = ?, mobile_number = ?, gender = ?, 
                parent_name = ?, parent_id = ?, address = ?, city = ?, grade = ?
                WHERE id = ?";

      
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssssi",
            $name, $birthday, $email, $mobile_number, $gender,
            $parent_name, $parent_nic, $address, $city, $grade, $id
        );


        if ($stmt->execute()) {
            echo "<script>alert('Student updated successfully.');</script>";
            header("Location:StudentView.php");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close(); 
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Edit.css">
    <title>Edit Student</title>
</head>
<body>
    <div class="container3" id="editStudent">
        <h1>Edit Student</h1>
        <form method="POST">
            <div class="allforms">
                <div class="form-group">
                    <label for="editName">Name:</label>
                    <input type="text" name="name" value="<?php echo isset($student['full_name']) ? $student['full_name'] : ''; ?>" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <label for="editBirthday">Birthday:</label>
                    <input type="date" name="birthday" value="<?php echo isset($student['dob']) ? $student['dob'] : ''; ?>" placeholder="Birthday" required>
                </div>

                <div class="form-group">
                    <label for="editEmail">Email:</label>
                    <input type="email" name="email" value="<?php echo isset($student['email']) ? $student['email'] : ''; ?>" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <label for="editMobileNumber">Mobile Number:</label>
                    <input type="text" name="mobile_number" value="<?php echo isset($student['mobile_number']) ? $student['mobile_number'] : ''; ?>" placeholder="Mobile Number" required>
                </div>

                <div class="form-group">
                    <label for="editGender">Gender:</label>
                    <input type="text" name="gender" value="<?php echo isset($student['gender']) ? $student['gender'] : ''; ?>" placeholder="Gender" required>
                </div>

                <div class="form-group">
                    <label for="editParentName">Parent Name:</label>
                    <input type="text" name="parent_name" value="<?php echo isset($student['parent_name']) ? $student['parent_name'] : ''; ?>" placeholder="Parent Name">
                </div>

                <div class="form-group">
                    <label for="editParentNIC">Parent NIC:</label>
                    <input type="text" name="parent_nic" value="<?php echo isset($student['parent_id']) ? $student['parent_id'] : ''; ?>" placeholder="Parent NIC">
                </div>

                <div class="form-group">
                    <label for="editAddress">Address:</label>
                    <input type="text" name="address" value="<?php echo isset($student['address']) ? $student['address'] : ''; ?>" placeholder="Address">
                </div>

                <div class="form-group">
                    <label for="editCity">City:</label>
                    <input type="text" name="city" value="<?php echo isset($student['city']) ? $student['city'] : ''; ?>" placeholder="City">
                </div>

                <div class="form-group">
                    <label for="editGrade">Grade:</label>
                    <input type="text" name="grade" value="<?php echo isset($student['grade']) ? $student['grade'] : ''; ?>" placeholder="Grade">
                </div>

                <button type="submit" name="update">Update</button>
            </div>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
