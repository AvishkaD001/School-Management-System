<!-- ****************** Student delete -->
<?php
include 'config.php';

// Delete a teacher
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM students WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>alert('Student delete succesfully');</script>";
        header(   "Location: StudentView.php");
        exit(); 
    } else {
        echo "Error: " . $conn->error;
        
    }
}

?>


<!-- ****************** Student delete -->
