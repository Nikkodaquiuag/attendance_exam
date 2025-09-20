<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['submit'])) {
    $reason = $_POST['reason'];
    $date = $_POST['date'];

    $sql = "INSERT INTO excuse_letters (user_id, date, reason, status)
            VALUES ('$user_id', '$date', '$reason', 'Pending')";
    if ($conn->query($sql)) {
        $msg = "<div class='success'>✅ Excuse submitted successfully!</div>";
    } else {
        $msg = "<div class='error'>❌ Error: ".$conn->error."</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Excuse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <a href="student_dashboard.php">Dashboard</a>
        <a href="view_excuse.php">View Excuses</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Submit Excuse Letter</h2>
        <?php if (!empty($msg)) echo $msg; ?>
        <form method="POST">
            <label for="date">Absent Date:</label>
            <input type="date" name="date" required>

            <label for="reason">Reason:</label>
            <textarea name="reason" rows="4" required></textarea>

            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
</body>
</html>
