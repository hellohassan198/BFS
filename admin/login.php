<?php
session_start();
include 'db.php';  // This should connect to your BS database

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check in admin table
    $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['user'] = $username;  // ✅ Session created
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    
    <style>
    body { 
        font-family: Arial, sans-serif; 
        background: url('img/admin.jpg') no-repeat center center fixed; 
        background-size: cover; 
        padding: 0; 
        margin: 0;
        height: 100vh; 
        display: flex; 
        justify-content: center; 
        align-items: center;
    }

    .login-box { 
        background-color: rgba(255, 255, 255, 0.9);  /* Slight transparent white */
        padding: 30px; 
        border-radius: 12px; 
        max-width: 400px; 
        width: 100%;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2); 
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    input[type="text"], input[type="password"] {
        width: 100%; 
        padding: 12px; 
        margin: 10px 0; 
        border-radius: 6px; 
        border: 1px solid #ccc; 
        box-sizing: border-box;
    }

    button {
        width: 100%; 
        padding: 12px; 
        background-color: #007bff; 
        color: white; 
        border: none; 
        border-radius: 6px; 
        cursor: pointer; 
        font-size: 16px;
    }

    button:hover {
        background-color: #0056b3;
    }

    .error {
        color: red;
        text-align: center;
    }
</style>

</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>
    <?php if (!empty($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
