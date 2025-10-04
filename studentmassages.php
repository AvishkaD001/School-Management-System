<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="Studenpage.css">
    <title>Student Messages and Replies</title>
    <style>
       /* Student Page Styling */

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

.card {
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-left:150px;
    width: 1000px;
    margin-bottom: 20px; /* Space between cards */
    background-color: #fff;
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.card-header {
    background-color: #007bff;
    color: white;
    font-size: 1.2em;
    font-weight: bold;
    padding: 10px;
    border-radius: 8px 8px 0 0;
}

.card-body {
    padding: 15px;
    color: #555;
}

.card-title {
    font-size: 1.1em;
    margin-bottom: 10px;
    color: #007bff;
}

.card-text {
    font-size: 1em;
    line-height: 1.6;
}

.card-footer {
    background-color: #f8f9fa;
    font-size: 0.9em;
    padding: 10px;
    text-align: right;
    color: #6c757d;
    border-radius: 0 0 8px 8px;
}

p {
    font-size: 1.1em;
    color: #333;
}

/* Additional Styles */
.row {
    display: block; /* This will make the cards display one below the other */
}


.message-container {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        width: 100%;
        margin-left:150px;
        width: 1000px;
        margin-bottom: 20px;
    }
    .message-container p {
        margin: 5px 0;
    }
    .message-container hr {
        border: 0;
        border-top: 1px solid #ccc;
        margin: 10px 0;
    }

    button{
width: 100%;
    }


</style>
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
                <li><a href="studentmassages.php"class="active">Massages</a></li>
                <li><a href="Studentsendmassages.php">Send Massages</a></li>
                <li><a href="StudentSupport.php">Support</a></li>
                <li><a href="studentprofile.php">Profile</a></li>
              

           </ul>
       </nav>
   </header>



<div class="container">
    <h2>Messages and Replies</h2>
    <div class="row">
        <?php
        include 'config.php'; 

        session_start();
        $student_id = $_SESSION['registration_id']; 

       
        $sql = "
            SELECT sr.id, sm.message AS original_message, sr.name , sr.reply_message, sr.created_at
            FROM studentreplies sr
            INNER JOIN studentmessages sm ON sr.message_id = sm.id
            WHERE sr.student_id = ?
        ";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='col-12 mb-4'>"; 
                echo "<div class='card'>";
                echo "<div class='card-header'>Your Message: " . htmlspecialchars($row['original_message']) . "</div>";
                echo "<div class='card-body'>ID: " . htmlspecialchars($row['id']) . "</div>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>Reply From: Admin . Reply To: " . htmlspecialchars($row['name']) . "</h5>";
                echo "<p class='card-text'>" . nl2br(htmlspecialchars($row['reply_message'])) . "</p>";
                echo "</div>";
                echo "<div class='card-footer text-muted'>Posted on: " . $row['created_at'] . "</div>";


  echo "<form method='POST' action='delete1.php'>";
  echo "<input type='hidden' name='id' value='" . htmlspecialchars($row['id']) . "'>";
  echo "<button type='submit' class='btn btn-danger'>Delete Reply</button>";
  echo "</form>";

                echo "</div>";
                echo "</div>";


                
              
            }
        } else {
            echo "<p>No replies found.</p>";
        }

        $stmt->close();
        $conn->close();
        ?>
    </div>






    <?php

include 'config.php';


if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id']; 


    $sql = "SELECT registration_id FROM students WHERE id = ?";


    if ($stmt = $conn->prepare($sql)) {

        $stmt->bind_param("s", $user_id);


        $stmt->execute();


        $result = $stmt->get_result();

 
        if ($result->num_rows > 0) {
      
            $row = $result->fetch_assoc();
            $registration_id = $row['registration_id']; 
        } else {
            echo "<p>No student found with the provided user ID.</p>";
            exit;
        }

    
        $stmt->close();
    } else {
        echo "<p>Error preparing the SQL statement: " . $conn->error . "</p>";
        exit;
    }

    $sql = "SELECT id, your_id, user_id, object, message, created_at FROM allmessages WHERE user_id = ?";

    if ($stmt = $conn->prepare($sql)) {

        $stmt->bind_param("s", $registration_id); 

        $stmt->execute();


        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
                echo "<div class='message-container'>";
                echo "<p><strong>ID:</strong> " . htmlspecialchars($row["id"]) . "</p>";
                echo "<p><strong>Message From ID:</strong> " . htmlspecialchars($row["your_id"]) . "</p>";
                echo "<p><strong>Message To ID:</strong> " . htmlspecialchars($row["user_id"]) . "</p>";
                echo "<p><strong>Object:</strong> " . htmlspecialchars($row["object"]) . "</p>";
                echo "<p><strong>Message:</strong> " . nl2br(htmlspecialchars($row["message"])) . "</p>";
                echo "<p><strong>Created At:</strong> " . htmlspecialchars($row["created_at"]) . "</p>";

                echo "<form method='POST' action='delete1.php'>";
                echo "<input type='hidden' name='id' value='" . htmlspecialchars($row['id']) . "'>";
                echo "<button type='submit' class='btn btn-danger'>Delete Message</button>";
                echo "</form>";

                echo "</div><hr>";

               
                
            }
        } else {
            echo "<p>No messages found.</p>";
        }

   
        $stmt->close();
    } else {
        echo "<p>Error preparing the SQL statement: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Session variable 'user_id' is not set. Please log in.</p>";
}


$conn->close();
?>






</div>

</body>
</html>
