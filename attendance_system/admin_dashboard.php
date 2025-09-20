<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all attendance with student info
$sql = "SELECT a.date, a.status, u.fullname, u.email, u.program
        FROM attendance a
        JOIN users u ON a.user_id = u.user_id
        ORDER BY a.date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_excuse.php">Manage Excuses</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>All Student Attendance</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>Student</th>
                <th>Program</th>
                <th>Email</th>
                <th>Status</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="<?php echo strtolower($row['status']); ?>">
                        <td><?php echo $row['date']; ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['program']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo ucfirst($row['status']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No attendance records found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
