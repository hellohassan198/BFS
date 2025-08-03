<?php
include 'db.php'; // admin/db.php agar aapka database yahan hai

$bfs_no = strtoupper(trim($_POST['customTrackingNumber'] ?? ''));

if (!$bfs_no) {
    echo "<p style='color:red'>No BFS number provided.</p>";
    exit;
}

// 1️⃣ Courier identify karo
$tracking = mysqli_query($conn, "SELECT * FROM tracking_records WHERE bfs_no = '$bfs_no'") or die(mysqli_error($conn));

if (mysqli_num_rows($tracking) > 0) {
    $tracking_data = mysqli_fetch_assoc($tracking);
    $courier = $tracking_data['courier'];

    // 2️⃣ Kaunsa table se data uthana hai?
    $courierTable = strtolower($courier); // APX => apx, DHL => dhl etc.

    // 3️⃣ Static shipment details fetch
    $static = mysqli_query($conn, "SELECT * FROM `$courierTable` WHERE bfs_no = '$bfs_no'");
    $static_data = mysqli_fetch_assoc($static);

    echo "<h2><i class='fas fa-truck'></i> Shipment Details (BFS No: " . htmlspecialchars($bfs_no) . ")</h2>";

    echo "<div class='timeline-content'>";
    echo "<p><strong>Courier:</strong> " . htmlspecialchars($courier) . "</p>";
    echo "<p><strong>Shipment Type:</strong> " . htmlspecialchars($static_data['shipment_type'] ?? 'N/A') . "</p>";
    echo "<p><strong>Shipment From:</strong> " . htmlspecialchars($static_data['shipment_from'] ?? 'N/A') . "</p>";
    echo "<p><strong>Shipment To:</strong> " . htmlspecialchars($static_data['shipment_to'] ?? 'N/A') . "</p>";
    echo "<p><strong>Shipment Pieces:</strong> " . htmlspecialchars($static_data['shipment_pieces'] ?? 'N/A') . "</p>";
    echo "<p><strong>Box Numbers:</strong> " . htmlspecialchars($static_data['box_numbers'] ?? 'N/A') . "</p>";
    echo "</div>";

    // 4️⃣ Shipment History
    $history = mysqli_query($conn, "SELECT * FROM add_history WHERE bfs_no = '$bfs_no' ORDER BY date DESC, time DESC");

    if (mysqli_num_rows($history) > 0) {
        echo "<h3><i class='fas fa-history'></i> Shipment History</h3>";
        echo "<div class='timeline'>";

        while ($row = mysqli_fetch_assoc($history)) {
            echo "<div class='timeline-item'>";
            echo "<div class='timeline-date'>" . htmlspecialchars($row['date']) . " - " . htmlspecialchars($row['time']) . "</div>";
            echo "<div class='timeline-content'>";
            echo "<p><strong>Location:</strong> " .htmlspecialchars($row['location']) . "</p>";
            echo "<p><strong>Status:</strong> " . htmlspecialchars($row['status']) . "</p>";
            echo "<p><strong>Tracking:</strong> " . htmlspecialchars($row['tracking']) . "</p>";
            echo "<p><strong>Comments:</strong> " . htmlspecialchars($row['comments']) . "</p>";
            echo "</div>";
            echo "</div>";
        }

        echo "</div>"; // timeline end

    } else {
    // 📅 Get datetime from tracking_records
    $datetime = htmlspecialchars($tracking_data['datetime'] ?? '');
    $dateObj = new DateTime($datetime);
    $bookedDate = $dateObj->format('Y-m-d');
    $bookedTime = $dateObj->format('H:i:s');

    // ✅ Styled message box (like a timeline item)
    echo "<h3><i class='fas fa-history'></i> Shipment History</h3>";
    echo "<div class='timeline'>";

    echo "<div class='timeline-item'>";
    echo "<div class='timeline-date'>" . $bookedDate . " - " . $bookedTime . "</div>";
    echo "<div class='timeline-content'>";
    echo "<p><strong>Status:</strong> Your shipment is booked and handed over to BFS.</p>";
    echo "</div>";
    echo "</div>"; // end timeline-item

    echo "</div>"; // end timeline
}
} else {
    echo "<p style='color:red'>No tracking information found for this BFS number.</p>";
}
?>
