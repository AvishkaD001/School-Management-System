
<!-- ******************teacher delete -->
<?php
include 'config.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM teachers WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>alert('Teacher delete succesfully');</script>";
        header(   "Location: Staffview.php");
        exit(); 
    } else {
        echo "Error: " . $conn->error;
        
    }
}

?>

<!-- ******************teacher delete -->









<!-- ****************** annoucements delete -->
<?php
include 'config.php';

// Delete a teacher
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM announcements WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>alert('announcements delete succesfully');</script>";
        header("Location: AnnoucementView.php");
        exit(); 
    } else {
        echo "Error: " . $conn->error;
        
    }
}

?>
<!-- ****************** annoucements delete -->



