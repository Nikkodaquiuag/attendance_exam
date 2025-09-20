<?php
session_start();
include 'database.php';

$error = '';
$success = '';

$programs = ["BS in Computer Science", "BS in Civil Engineering", "BS in Information Technology", "BS in Mechanical Engineering"]; // predefined programs

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $program = isset($_POST['program']) ? trim($_POST['program']) : null;

    // Admin does not need program
    if ($role === 'student' && empty($program)) {
        $error = "❌ Program is required for students!";
    } else {
        // Check if email exists
        $check = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = "❌ Email already registered!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role, program) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $fullname, $email, $hashed_password, $role, $program);
            if ($stmt->execute()) {
                $success = "✅ Registration successful!";
            } else {
                $error = "❌ Registration failed: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function toggleProgramField() {
            const role = document.getElementById('role').value;
            const programField = document.getElementById('programField');
            if (role === 'admin') {
                programField.style.display = 'none';
            } else {
                programField.style.display = 'block';
            }
        }
    </script>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
    </div>

    <div class="container">
        <h2>Register</h2>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

        <form method="POST">
            <label>Full Name:</label>
            <input type="text" name="fullname" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" id="role" onchange="toggleProgramField()" required>
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>

            <div id="programField">
                <label>Program:</label>
                <select name="program">
                    <option value="">-- Select Program --</option>
                    <?php foreach($programs as $p): ?>
                        <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit">Register</button>
        </form>
    </div>

    <script>
        toggleProgramField(); // initial check
    </script>
</body>
</html>
