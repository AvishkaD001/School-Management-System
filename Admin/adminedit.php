<?php
include 'config.php';


$admin = null;
$id = null; 

if (isset($_GET['id'])) {
    $id = $_GET['id']; 

    $sql = "SELECT * FROM admin WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); 
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close(); 
}

if (isset($_POST['update']) && isset($id)) {
    
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill in all required fields.');</script>";
    } else {

        $sql = "UPDATE admin SET email = ?, password = ? WHERE id = ?";

      
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $email, $password, $id);


        if ($stmt->execute()) {
            echo "<script>alert('Admin updated successfully.');</script>";
            header("Location: AdminView.php");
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
    <title>Edit Admin</title>
</head>
<body>
    <div class="container3" id="editAdmin">
        <h1>Edit Admin</h1>
        <form method="POST">
            <div class="allforms">
                <div class="form-group">
                    <label for="editEmail">Email:</label>
                    <input type="email" name="email" value="<?php echo isset($admin['email']) ? $admin['email'] : ''; ?>" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <label for="editpassword">Password:</label>
                    <input type="text" name="password" value="<?php echo isset($admin['password']) ? $admin['password'] : ''; ?>" placeholder="password" required>
                </div>

                <button type="submit" name="update">Update</button>
            </div>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>
