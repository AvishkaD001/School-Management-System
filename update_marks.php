<?php
include 'Config.php';

// Get data from request
$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];
$marks = $data['marks'];

// Update marks
$sql = "UPDATE marks SET marks = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $marks, $id);

$response = [];

if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['success'] = false;
}

echo json_encode($response);

$stmt->close();
$conn->close();
?>
