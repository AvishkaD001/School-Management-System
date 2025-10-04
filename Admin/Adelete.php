<!-- ****************** admin delete -->
<?php
include 'config.php';

// Delete a teacher
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM admin WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>alert('admin delete succesfully');</script>";
        header(   "Location: AdminView.php");
        exit(); 
    } else {
        echo "Error: " . $conn->error;
        
    }
}

?>


<!-- ****************** admin delete -->
 