<?php
include 'includes/db.php';

$error = "";
$success = "";

// load plans for the dropdown
$plans = $conn->query("SELECT id, plan_name, price, duration_days FROM membership_plans ORDER BY price");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $gender    = $_POST['gender'];
    $plan_id   = intval($_POST['plan_id']);
    $password  = $_POST['password'];

    if ($full_name === "" || $email === "" || $phone === "" || $gender === "" || $plan_id === 0 || $password === "") {
        $error = "Please fill in all fields.";
    } else {
        // check duplicate email
        $check = $conn->prepare("SELECT id FROM members WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO members (full_name, email, password, phone, gender, plan_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssi", $full_name, $email, $hashed, $phone, $gender, $plan_id);

            if ($stmt->execute()) {
                $new_member_id = $stmt->insert_id;

                // record the joining fee as the first payment
                $price_stmt = $conn->prepare("SELECT price FROM membership_plans WHERE id = ?");
                $price_stmt->bind_param("i", $plan_id);
                $price_stmt->execute();
                $price = $price_stmt->get_result()->fetch_assoc()['price'];
                $price_stmt->close();

                $pay_stmt = $conn->prepare("INSERT INTO payments (member_id, plan_id, amount, payment_date, method) VALUES (?, ?, ?, CURDATE(), 'Cash')");
                $pay_stmt->bind_param("iid", $new_member_id, $plan_id, $price);
                $pay_stmt->execute();
                $pay_stmt->close();

                $success = "Account created successfully! You can now sign in.";
            } else {
                $error = "Something went wrong. Please try again.";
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
    <title>Sign Up - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <div class="auth-shell">
        <?php
            $hero_heading = "Join The<br>Floor.";
            $hero_copy = "Pick a membership plan, set up your account, and you're ready to book your first class.";
            include 'includes/auth-hero.php';
        ?>

        <div class="auth-side">
            <div class="auth-box">
                <h2>Create Account</h2>
                <p class="sub">Set up your FitX Gym membership</p>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>

                    <label>Email</label>
                    <input type="email" name="email" required>

                    <label>Phone</label>
                    <input type="text" name="phone" required>

                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">-- Select --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>

                    <label>Membership Plan</label>
                    <select name="plan_id" required>
                        <option value="">-- Select a plan --</option>
                        <?php while ($p = $plans->fetch_assoc()): ?>
                            <option value="<?php echo $p['id']; ?>">
                                <?php echo htmlspecialchars($p['plan_name']); ?>
                                - ৳<?php echo number_format($p['price'], 2); ?> / <?php echo $p['duration_days']; ?> days
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <button type="submit">Sign Up</button>
                </form>

                <div class="link-line">
                    Already have an account? <a href="login.php">Sign In</a>
                </div>
            </div>
        </div>
    </div>
    <script src="app.js"></script>
</body>
</html>
