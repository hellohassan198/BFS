<?php
$servername = "localhost";
$username = "root"; // Your database username
$password = "";     // Your database password
$dbname = "BS";    // CAPITAL LETTERS - BFS

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
