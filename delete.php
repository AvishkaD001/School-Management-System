<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete a reply
    if (isset($_POST['id'])) {
        $reply_id = $_POST['id'];

        $sql = "DELETE FROM teacherreplies WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $reply_id);

            if ($stmt->execute()) {
                echo "<script type='text/javascript'>alert('Reply deleted successfully.');</script>";
                header("Location: Teachesmassages.php");
                exit();
            } else {
                echo "Error: " . $conn->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing the SQL statement.";
        }
    }

    // Delete a message
    if (isset($_POST['id'])) {
        $message_id = $_POST['id'];

        $sql = "DELETE FROM allmessages WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $message_id);

            if ($stmt->execute()) {
                echo "<script type='text/javascript'>alert('Message deleted successfully.');</script>";
                header("Location: Teachesmassages.php");
                exit();
            } else {
                echo "Error: " . $conn->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing the SQL statement.";
        }
    }
}

$conn->close();
?>
