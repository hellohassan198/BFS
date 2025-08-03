<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "BFS");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

// No hashing used (as requested)
$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    header("Location: index.php");
} else {
    header("Location: login.php?error=1");
}

$conn->close();
?>
