<?php
session_start();
include 'database.php';

// Ensure admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle approve/reject actions
if (isset($_POST['action']) && isset($_POST['excuse_id'])) {
    $excuse_id = intval($_POST['excuse_id']);
    $action = $_POST['action']; // 'approved' or 'rejected'

    // Update excuse status
    $conn->query("UPDATE excuse_letters SET status='$action' WHERE excuse_id=$excuse_id");

    if ($action === 'approved') {
        // Update attendance to 'excused'
        $excuse_result = $conn->query("SELECT user_id, date FROM excuse_letters WHERE excuse_id=$excuse_id");
        $excuse = $excuse_result->fetch_assoc();
        $user_id = $excuse['user_id'];
        $date = $excuse['date'];

        // Check if attendance exists
        $check_attendance = $conn->query("SELECT * FROM attendance WHERE user_id=$user_id AND date='$date'");
        if ($check_attendance->num_rows > 0) {
            $conn->query("UPDATE attendance SET status='excused' WHERE user_id=$user_id AND date='$date'");
        } else {
            $conn->query("INSERT INTO attendance (user_id, date, status) VALUES ($user_id, '$date', 'excused')");
        }
    }
}

// Program filter
$program_filter = '';
$selected_program = '';
if (isset($_GET['program']) && $_GET['program'] !== '') {
    $selected_program = $conn->real_escape_string($_GET['program']);
    $program_filter = "WHERE u.program='$selected_program'";
}

// Fetch excuse letters with optional program filter
$sql = "SELECT e.excuse_id, e.date AS excuse_date, e.reason, e.status, u.fullname, u.email, u.program
        FROM excuse_letters e
        JOIN users u ON e.user_id = u.user_id
        $program_filter
        ORDER BY e.created_at DESC";

$result = $conn->query($sql);

// Fetch all programs for dropdown
$programs_result = $conn->query("SELECT DISTINCT program FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Excuse Letters</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #007BFF; color: white; }
        .pending { background: #fff3cd; }  /* yellow */
        .approved { background: #c8e6c9; } /* green */
        .rejected { background: #ffcdd2; } /* red */
        form { display: inline; }
        .filter-form { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_excuse.php">Manage Excuses</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Manage Excuse Letters</h2>

        <!-- Filter by program -->
        <form method="GET" class="filter-form">
            <label>Filter by Program:</label>
            <select name="program" onchange="this.form.submit()">
                <option value="">All Programs</option>
                <?php while($p = $programs_result->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($p['program']); ?>"
                        <?php if($selected_program == $p['program']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($p['program']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        <table>
            <tr>
                <th>Student</th>
                <th>Program</th>
                <th>Email</th>
                <th>Date of Absence</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="<?php echo strtolower($row['status']); ?>">
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['program']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo $row['excuse_date']; ?></td>
                        <td><?php echo htmlspecialchars($row['reason']); ?></td>
                        <td><?php echo ucfirst($row['status']); ?></td>
                        <td>
                            <?php if ($row['status']=='pending'): ?>
                                <form method="POST">
                                    <input type="hidden" name="excuse_id" value="<?php echo $row['excuse_id']; ?>">
                                    <button type="submit" name="action" value="approved">Approve</button>
                                    <button type="submit" name="action" value="rejected">Reject</button>
                                </form>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No excuse letters found for this program.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
