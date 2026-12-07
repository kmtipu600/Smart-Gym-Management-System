<?php
include 'includes/db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $role      = $_POST['role'];
    $password  = $_POST['password'];

    if ($full_name === "" || $username === "" || $password === "") {
        $error = "Please fill in all fields.";
    } else {
        $check = $conn->prepare("SELECT id FROM staff WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "That username is already taken.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO staff (full_name, username, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $full_name, $username, $hashed, $role);
            if ($stmt->execute()) {
                $success = "Staff account created! You can now sign in.";
            } else {
                $error = "Something went wrong. Try again.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Staff Account - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="auth-shell">
        <div class="auth-hero" style="background-image:url('https://images.pexels.com/photos/32512791/pexels-photo-32512791.jpeg?auto=compress&cs=tinysrgb&w=1200');">
            <div class="kicker">FITX GYM &mdash; STAFF BACK OFFICE</div>
            <h1>Staff<br>Onboarding.</h1>
            <p class="lede">Create the first staff account to unlock the back office. In a real deployment this page would be locked down after setup.</p>
        </div>

        <div class="auth-side">
            <div class="auth-box">
                <h2>Create Staff Account</h2>
                <p class="sub">For gym managers &amp; administrators</p>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>

                    <label>Username</label>
                    <input type="text" name="username" required>

                    <label>Role</label>
                    <select name="role" required>
                        <option value="Manager">Manager</option>
                        <option value="Admin">Admin</option>
                    </select>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <button type="submit">Create Account</button>
                </form>

                <div class="link-line">
                    Already have an account? <a href="login.php">Sign In</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
