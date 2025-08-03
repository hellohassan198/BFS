<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$bfs_no = $conn->real_escape_string($data['bfs_no']);
$courier = $conn->real_escape_string($data['courier']);
$shipper = $conn->real_escape_string($data['shipper']);
$consignee = $conn->real_escape_string($data['consignee']);
$destination = $conn->real_escape_string($data['destination']);
$datetime = date('Y-m-d H:i:s');

// INSERT new BFS record
$sql = "INSERT INTO tracking_records (bfs_no, courier, tracking_no, shipper, consignee, destination, datetime)
        VALUES ('$bfs_no', '$courier', '', '$shipper', '$consignee', '$destination', '$datetime')";

if ($conn->query($sql) === TRUE) {
    echo "BFS saved successfully!";
} else {
    echo "Error saving BFS: " . $conn->error;
}




?>
