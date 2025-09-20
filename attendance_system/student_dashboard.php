<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch student info
$user_sql = "SELECT fullname, program FROM users WHERE user_id=$user_id";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

// Attendance submission
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $today = date('Y-m-d');

    // Check if already marked today
    $check = $conn->query("SELECT * FROM attendance WHERE user_id=$user_id AND date='$today'");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE attendance SET status='$status' WHERE user_id=$user_id AND date='$today'");
        $message = "✅ Attendance updated successfully!";
    } else {
        $conn->query("INSERT INTO attendance (user_id, date, status) VALUES ($user_id, '$today', '$status')");
        $message = "✅ Attendance marked successfully!";
    }
}

// Fetch latest 7 attendance records
$result = $conn->query("SELECT date, status FROM attendance WHERE user_id=$user_id ORDER BY date DESC LIMIT 7");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #007BFF; color: white; }
        .present { background: #c8e6c9; }
        .absent { background: #ffcdd2; }
        .excused { background: #fff9c4; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="student_dashboard.php">Dashboard</a>
        <a href="submit_excuse.php">Submit Excuse</a>
        <a href="view_excuse.php">View Excuses</a>
        <a href="student_attendance.php">My Attendance</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($user['fullname']); ?> (<?php echo htmlspecialchars($user['program']); ?>)</h2>

        <?php if ($message) echo "<p><b>$message</b></p>"; ?>

        <form method="POST">
            <label>Mark your attendance for today (<?php echo date("Y-m-d"); ?>):</label><br><br>
            <select name="status" required>
                <option value="present">Present</option>
                <option value="absent">Absent</option>
                <option value="excused">Excused</option>
            </select>
            <button type="submit">Submit</button>
        </form>

        <h3>Recent Attendance</h3>
        <table>
            <tr><th>Date</th><th>Status</th></tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="<?php echo strtolower($row['status']); ?>">
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo ucfirst($row['status']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="2">No records yet.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
