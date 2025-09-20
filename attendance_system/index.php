<?php
session_start();

// if already logged in, redirect based on role
if(isset($_SESSION['user_id'])){
    if($_SESSION['role'] == 'student'){
        header("Location: student_dashboard.php");
        exit();
    } elseif($_SESSION['role'] == 'admin'){
        header("Location: admin_dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        Attendance System |
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>

    <div class="container">
        <h2>Welcome to the Attendance System</h2>
        <p>This system allows students to track attendance and submit excuse letters, while admins can manage attendance and review excuse letters.</p>
        <p>
            ➡️ <a href="login.php">Login</a> if you already have an account.  
            <br>
            📝 <a href="register.php">Register</a> if you are a new user.
        </p>
    </div>
</body>
</html>

