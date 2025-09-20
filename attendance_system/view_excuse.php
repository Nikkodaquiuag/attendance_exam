<?php
session_start();
include 'database.php';

// Ensure student is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch student info
$user_result = $conn->query("SELECT fullname, program FROM users WHERE user_id=$user_id");
$user = $user_result->fetch_assoc();

// Fetch student excuse letters
$excuse_sql = "SELECT e.excuse_id, e.date AS excuse_date, e.reason, e.status, u.program
               FROM excuse_letters e
               JOIN users u ON e.user_id = u.user_id
               WHERE e.user_id = $user_id
               ORDER BY e.created_at DESC";

$excuse_result = $conn->query($excuse_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Excuse Letters</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #007BFF; color: white; }
        .pending { background: #fff3cd; }  /* yellow */
        .approved { background: #c8e6c9; } /* green */
        .rejected { background: #ffcdd2; } /* red */
    </style>
</head>
<body>
    <div class="navbar">
        <a href="student_dashboard.php">Dashboard</a>
        <a href="view_excuse.php">My Excuse Letters</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>My Excuse Letters</h2>
        <p>
            <strong>Student:</strong> <?php echo htmlspecialchars($user['fullname']); ?> | 
            <strong>Program:</strong> <?php echo htmlspecialchars($user['program']); ?>
        </p>

        <table>
            <tr>
                <th>Date of Absence</th>
                <th>Reason</th>
                <th>Program</th>
                <th>Status</th>
            </tr>

            <?php if ($excuse_result->num_rows > 0): ?>
                <?php while ($row = $excuse_result->fetch_assoc()): ?>
                    <tr class="<?php echo strtolower($row['status']); ?>">
                        <td><?php echo $row['excuse_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['reason']); ?></td>
                        <td><?php echo htmlspecialchars($row['program']); ?></td>
                        <td><?php echo ucfirst($row['status']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No excuse letters submitted yet.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
