<?php
include 'includes/auth.php'; // starts session
include 'includes/db.php';

// already logged in? go to dashboard
if (isset($_SESSION['member_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, full_name, password FROM members WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $member = $result->fetch_assoc();
        if (password_verify($password, $member['password'])) {
            $_SESSION['member_id']   = $member['id'];
            $_SESSION['member_name'] = $member['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign In - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <div class="auth-shell">
        <?php
            $hero_heading = "Train.<br>Track.<br>Transform.";
            $hero_copy = "Sign in to book your next class, log a check-in, and keep your progress on record.";
            include 'includes/auth-hero.php';
        ?>

        <div class="auth-side">
            <div class="auth-box">
                <h2>Welcome Back</h2>
                <p class="sub">Sign in to your FitX Gym account</p>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <label>Email</label>
                    <input type="email" name="email" required autofocus>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <button type="submit">Sign In</button>
                </form>

                <div class="link-line">
                    Don't have an account? <a href="register.php">Sign Up</a>
                </div>
            </div>
        </div>
    </div>
    <script src="app.js"></script>
</body>
</html>
