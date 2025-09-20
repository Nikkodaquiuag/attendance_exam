<?php
session_start();
include 'database.php';

$user_id = $_SESSION['user_id'];

// ✅ Fetch attendance records
$sql = "SELECT date, status FROM attendance WHERE user_id=$user_id ORDER BY date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Attendance</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background: #007BFF;
            color: white;
        }
        .present { background: #c8e6c9; }   /* green */
        .absent { background: #ffcdd2; }    /* red */
        .excused { background: #fff9c4; }   /* yellow */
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
        <h2>My Attendance Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="<?php echo strtolower($row['status']); ?>">
                            <td><?php echo $row['date']; ?></td>
                            <td><?php echo ucfirst($row['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2">No attendance records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
