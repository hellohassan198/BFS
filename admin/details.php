
<!-- apxxxxx -->

<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>


<?php
// ✅ Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';

$bfs_no = $_GET['bfs'] ?? '';

// --- SAVE or UPDATE STATIC DETAILS ---
if (isset($_POST['save_static'])) {
    $shipment_type = mysqli_real_escape_string($conn, $_POST['shipment_type']);
    $shipment_from = mysqli_real_escape_string($conn, $_POST['shipment_from']);
    $shipment_to = mysqli_real_escape_string($conn, $_POST['shipment_to']);
    $shipment_pieces = mysqli_real_escape_string($conn, $_POST['shipment_pieces']);
    $box_numbers = mysqli_real_escape_string($conn, $_POST['box_numbers']);

    $check = mysqli_query($conn, "SELECT * FROM apx WHERE bfs_no = '$bfs_no'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO apx 
        (bfs_no, shipment_type, shipment_from, shipment_to, shipment_pieces, box_numbers) 
        VALUES 
        ('$bfs_no', '$shipment_type', '$shipment_from', '$shipment_to', '$shipment_pieces', '$box_numbers')")
        or die(mysqli_error($conn));
    } else {
        mysqli_query($conn, "UPDATE apx SET 
        shipment_type='$shipment_type', 
        shipment_from='$shipment_from', 
        shipment_to='$shipment_to', 
        shipment_pieces='$shipment_pieces', 
        box_numbers='$box_numbers' 
        WHERE bfs_no = '$bfs_no'") 
        or die(mysqli_error($conn));
    }
    header("Location: details.php?bfs=$bfs_no"); // Redirect after save to prevent form resubmission
    exit;
}

// --- ADD SHIPMENT HISTORY ---
if (isset($_POST['add_history'])) {
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $tracking = mysqli_real_escape_string($conn, $_POST['tracking']);
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);

    $current_date = date('Y-m-d');
    $current_time = date('H:i:s');

    mysqli_query($conn, "INSERT INTO add_history 
    (bfs_no, date, time, location, status, tracking, comments) 
    VALUES 
    ('$bfs_no', '$current_date', '$current_time', '$location', '$status', '$tracking', '$comments')")
    or die(mysqli_error($conn));
    header("Location: details.php?bfs=$bfs_no");
    exit;
}

// --- DELETE HISTORY ROW ---
if (isset($_GET['delete_history'])) {
    $history_id = intval($_GET['delete_history']);
    mysqli_query($conn, "DELETE FROM add_history WHERE id = $history_id AND bfs_no = '$bfs_no'")
    or die(mysqli_error($conn));
    header("Location: details.php?bfs=$bfs_no");
    exit;
}

/* --- FETCH STATIC DATA --- */
$static = mysqli_query($conn, "SELECT * FROM apx WHERE bfs_no = '$bfs_no'");
$static_data = mysqli_fetch_assoc($static);

/* --- FETCH HISTORY DATA --- */
$history = mysqli_query($conn, "SELECT * FROM add_history WHERE bfs_no = '$bfs_no'") or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shipment Details</title>
    
    <link rel="stylesheet" href="stylecss/styledetail.css">

    <script>
        function enableEdit() {
            var fields = document.querySelectorAll(".static-field");
            fields.forEach(function(field) {
                field.disabled = false;
            });
            document.getElementById("editBtn").style.display = "none";
            document.getElementById("saveBtn").style.display = "block";
        }

        // back browser
        history.pushState(null, null, location.href);
    window.onpopstate = function () {
        window.location.href = "index.php";
    };
    </script>
</head>
<body>

<div class="container">
<a href="logout.php" class="logout-btn" >Logout</a>

    <a href="index.php" class="back-btn">⬅ Back to Admin Page</a>

    <h2>Shipment Details (BFS No: <?php echo htmlspecialchars($bfs_no); ?>)</h2>

    <form method="POST">
        <label>Shipment Type</label>
        <input type="text" name="shipment_type" value="<?php echo htmlspecialchars($static_data['shipment_type'] ?? ''); ?>" class="static-field" <?php if($static_data) echo "disabled"; ?> required>

        <label>Shipment From</label>
        <input type="text" name="shipment_from" value="<?php echo htmlspecialchars($static_data['shipment_from'] ?? ''); ?>" class="static-field" <?php if($static_data) echo "disabled"; ?> required>

        <label>Shipment To</label>
        <input type="text" name="shipment_to" value="<?php echo htmlspecialchars($static_data['shipment_to'] ?? ''); ?>" class="static-field" <?php if($static_data) echo "disabled"; ?> required>

        <label>Shipment Pieces</label>
        <input type="number" name="shipment_pieces" value="<?php echo htmlspecialchars($static_data['shipment_pieces'] ?? ''); ?>" class="static-field" <?php if($static_data) echo "disabled"; ?> required>

        <label>Box Numbers</label>
        <input type="text" name="box_numbers" value="<?php echo htmlspecialchars($static_data['box_numbers'] ?? ''); ?>" class="static-field" <?php if($static_data) echo "disabled"; ?> required>

        <?php if($static_data): ?>
            <button type="button" onclick="enableEdit()" id="editBtn" class="save-btn">Edit Details</button>
            <button type="submit" name="save_static" id="saveBtn" class="save-btn" style="display:none;">Save Changes</button>
        <?php else: ?>
            <button type="submit" name="save_static" class="save-btn">Save Static Details</button>
        <?php endif; ?>
    </form>

    <h3>Add Shipment History</h3>
    <form method="POST">
        <label>Location</label><input type="text" name="location" required>
        <label>Status</label><input type="text" name="status" required>
        <label>Tracking</label><input type="text" name="tracking" required>
        <label>Comments</label><input type="text" name="comments" required>
        <button type="submit" name="add_history" class="save-btn">Add History</button>
    </form>

    <h3>Shipment History</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th><th>Time</th><th>Location</th><th>Status</th><th>Tracking</th><th>Comments</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($history)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['date'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['time'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['location'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['status'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['tracking'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['comments'] ?? ''); ?></td>
                    <td>
                        <a href="details.php?bfs=<?php echo urlencode($bfs_no); ?>&delete_history=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this history record?');">
                            <button type="button" class="delete-btn">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
