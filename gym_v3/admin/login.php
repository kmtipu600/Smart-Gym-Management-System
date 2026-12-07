<?php
include 'includes/auth.php';
include 'includes/db.php';

if (isset($_SESSION['staff_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM staff WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $staff = $result->fetch_assoc();
        if (password_verify($password, $staff['password'])) {
            $_SESSION['staff_id']   = $staff['id'];
            $_SESSION['staff_name'] = $staff['full_name'];
            $_SESSION['staff_role'] = $staff['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No staff account found with that username.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Login - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="auth-shell">
        <div class="auth-hero" style="background-image:url('https://images.pexels.com/photos/28636776/pexels-photo-28636776.jpeg?auto=compress&cs=tinysrgb&w=1200');">
            <div class="kicker">FITX GYM &mdash; STAFF BACK OFFICE</div>
            <h1>Run The<br>Floor.</h1>
            <p class="lede">Manage members, trainers, class schedules, and the food &amp; exercise libraries from one place.</p>
            <div class="stat-row">
                <div><div class="num">8</div><div class="lbl">Data Tables</div></div>
                <div><div class="num">100%</div><div class="lbl">Separate Login</div></div>
            </div>
        </div>

        <div class="auth-side">
            <div class="auth-box">
                <h2>Staff Sign In</h2>
                <p class="sub">This is a separate login from the member portal</p>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <button type="submit">Sign In</button>
                </form>

                <div class="link-line">
                    First time setting up? <a href="register.php">Create a staff account</a>
                </div>
                <div class="link-line">
                    <a href="../login.php">&larr; Back to Member Portal</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
