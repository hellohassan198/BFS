<?php
include 'db.php'; // database connection

header('Content-Type: application/json');

// Show latest records first
$sql = "SELECT * FROM tracking_records ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

$records = [];

while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}

echo json_encode($records);
?>
