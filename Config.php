<?php
$servername = "localhost"; // Change if using a different server
$username = "root"; // Default username for local MySQL
$password = ""; // Default password for local MySQL
$dbname = "SchoolManagement";

$conn = new mysqli($servername, $username, $password, $dbname);



// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>