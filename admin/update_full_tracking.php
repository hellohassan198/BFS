<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$bfs_no = $data['bfs_no'];
$courier = $data['courier'];
$tracking_no = $data['tracking_no'];
$shipper = $data['shipper'];
$consignee = $data['consignee'];
$destination = $data['destination'];

$sql = "UPDATE tracking_records SET 
          courier = '$courier',
          tracking_no = '$tracking_no',
          shipper = '$shipper',
          consignee = '$consignee',
          destination = '$destination'
        WHERE bfs_no = '$bfs_no'";

if (mysqli_query($conn, $sql)) {
  echo "Record updated successfully!";
} else {
  echo "Error updating record: " . mysqli_error($conn);
}
?>
<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$bfs_no = $data['bfs_no'];
$courier = $data['courier'];
$tracking_no = $data['tracking_no'];
$shipper = $data['shipper'];
$consignee = $data['consignee'];
$destination = $data['destination'];

$sql = "UPDATE tracking_records SET 
          courier = '$courier',
          tracking_no = '$tracking_no',
          shipper = '$shipper',
          consignee = '$consignee',
          destination = '$destination'
        WHERE bfs_no = '$bfs_no'";

if (mysqli_query($conn, $sql)) {
  echo "Record updated successfully!";
} else {
  echo "Error updating record: " . mysqli_error($conn);
}
?>
