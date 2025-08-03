<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$bfs_no = $conn->real_escape_string($data['bfs_no']);
$tracking_no = $conn->real_escape_string($data['tracking_no']);

// Update the tracking number in database
$sql = "UPDATE tracking_records SET tracking_no='$tracking_no' WHERE bfs_no='$bfs_no'";

if ($conn->query($sql) === TRUE) {
    echo "Tracking number saved successfully!";
} else {
    echo "Error saving tracking number.";
}
?>
