<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$bfs_no = $data['bfs_no'];

$sql = "DELETE FROM tracking_records WHERE bfs_no = '$bfs_no'";

if (mysqli_query($conn, $sql)) {
  echo "Record deleted successfully!";
} else {
  echo "Error deleting record: " . mysqli_error($conn);
}
?>
