<?php
include 'config.php'; 
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $sql = "SELECT * FROM events WHERE id = $id";
    $result = $conn->query($sql);
    $event = $result->fetch_assoc();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $event_name = $_POST['event_name'];
        $event_date = $_POST['event_date'];
        $event_time_start = $_POST['event_time_start'];
        $event_time_end = $_POST['event_time_end'];
        $event_venue = $_POST['event_venue'];
        $event_description = $_POST['event_description'];

        $update_sql = "UPDATE events SET event_name='$event_name', event_date='$event_date', event_time_start='$event_time_start', event_time_end='$event_time_end', event_venue='$event_venue', event_description='$event_description' WHERE id = $id";
        
        if ($conn->query($update_sql) === TRUE) {
            echo "<script>alert('Event updated successfully!');</script>";
            header('Location: Viewevent.php');
        } else {
            echo "Error: " . $conn->error;
        }
    }
} else {
    echo "Invalid Event ID!";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-top: 20px;
        }
        .form-container {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .form-container label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
            color: #4CAF50;
        }
        .form-container input,
        .form-container textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        .form-container input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .form-container input[type="submit"]:hover {
            background-color: #45a049;
        }
        .form-container textarea {
            resize: none;
            height: 100px;
        }
        .form-container .back-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
            transition: color 0.3s ease;
        }
        .form-container .back-link:hover {
            color: #388e3c;
        }
    </style>
</head>
<body>

<h1>Edit Event</h1>
<div class="form-container">
    <form method="post">
        <label for="event_name">Event Name:</label>
        <input type="text" id="event_name" name="event_name" value="<?php echo htmlspecialchars($event['event_name']); ?>" required>

        <label for="event_date">Event Date:</label>
        <input type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" required>

        <label for="event_time_start">Start Time:</label>
        <input type="time" id="event_time_start" name="event_time_start" value="<?php echo htmlspecialchars($event['event_time_start']); ?>" required>

        <label for="event_time_end">End Time:</label>
        <input type="time" id="event_time_end" name="event_time_end" value="<?php echo htmlspecialchars($event['event_time_end']); ?>" required>

        <label for="event_venue">Venue:</label>
        <input type="text" id="event_venue" name="event_venue" value="<?php echo htmlspecialchars($event['event_venue']); ?>" required>

        <label for="event_description">Description:</label>
        <textarea id="event_description" name="event_description" required><?php echo htmlspecialchars($event['event_description']); ?></textarea>

        <input type="submit" value="Update Event">
    </form>
    <a href="Viewevent.php" class="back-link">Go Back</a>
</div>

</body>
</html>
