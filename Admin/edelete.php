<!-- ****************** events delete -->
<?php
include 'config.php';

// Delete a teacher
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM events WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>alert('events delete succesfully');</script>";
        header(   "Location:Viewevent.php");
        exit(); 
    } else {
        echo "Error: " . $conn->error;
        
    }
}

?>
<!-- ****************** events delete -->