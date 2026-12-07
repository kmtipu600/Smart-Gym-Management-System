<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];

// profile + plan (JOIN)
$stmt = $conn->prepare("
    SELECT m.full_name, m.email, m.phone, m.gender, m.join_date,
           p.plan_name, p.price, p.duration_days, p.class_limit_per_week
    FROM members m
    JOIN membership_plans p ON m.plan_id = p.id
    WHERE m.id = ?
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();

// currently checked in?
$stmt = $conn->prepare("SELECT id, check_in FROM attendance WHERE member_id = ? AND check_out IS NULL");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$open_session = $stmt->get_result()->fetch_assoc();
$stmt->close();

// total visits
$stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM attendance WHERE member_id = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$total_visits = $stmt->get_result()->fetch_assoc()['cnt'];
$stmt->close();

// upcoming bookings
$stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM bookings WHERE member_id = ? AND status = 'Booked' AND booking_date >= CURDATE()");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$upcoming = $stmt->get_result()->fetch_assoc()['cnt'];
$stmt->close();

// latest weight log
$stmt = $conn->prepare("SELECT weight_kg, log_date FROM progress_logs WHERE member_id = ? ORDER BY log_date DESC LIMIT 1");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$latest_weight = $stmt->get_result()->fetch_assoc();
$stmt->close();

// current active personal trainer
$stmt = $conn->prepare("
    SELECT t.full_name, t.specialization
    FROM trainer_assignments ta
    JOIN trainers t ON ta.trainer_id = t.id
    WHERE ta.member_id = ? AND ta.status = 'Active'
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$my_trainer = $stmt->get_result()->fetch_assoc();
$stmt->close();

// today's calories burned (workouts) and consumed (diet)
$stmt = $conn->prepare("SELECT COALESCE(SUM(calories_burned),0) AS total FROM workout_entries WHERE member_id = ? AND log_date = CURDATE()");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$cal_burned_today = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COALESCE(SUM(calories_consumed),0) AS total FROM diet_logs WHERE member_id = ? AND log_date = CURDATE()");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$cal_in_today = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <div class="page-hero" style="background-image:url('https://images.pexels.com/photos/32512791/pexels-photo-32512791.jpeg?auto=compress&cs=tinysrgb&w=1200');">
            <div class="page-hero-title">
                <h2>Welcome, <?php echo htmlspecialchars($profile['full_name']); ?> 💪</h2>
                <p>Here's where you stand today.</p>
            </div>
        </div>

        <p>
            <strong>Email:</strong> <?php echo htmlspecialchars($profile['email']); ?><br>
            <strong>Phone:</strong> <?php echo htmlspecialchars($profile['phone']); ?><br>
            <strong>Gender:</strong> <?php echo htmlspecialchars($profile['gender']); ?><br>
            <strong>Member Since:</strong> <?php echo htmlspecialchars($profile['join_date']); ?>
        </p>

        <div class="stat-grid">
            <div class="stat-card js-reveal">
                <div class="stat-label">Current Plan</div>
                <div class="stat-value" style="font-size:24px;"><?php echo htmlspecialchars($profile['plan_name']); ?></div>
                <div class="stat-sub">৳<?php echo number_format($profile['price'], 2); ?> / <?php echo $profile['duration_days']; ?> days · up to <?php echo $profile['class_limit_per_week']; ?> classes/week</div>
            </div>
            <div class="stat-card js-reveal">
                <div class="stat-label">Total Gym Visits</div>
                <div class="stat-value js-countup" data-target="<?php echo (int) $total_visits; ?>">0</div>
            </div>
            <div class="stat-card js-reveal">
                <div class="stat-label">Upcoming Bookings</div>
                <div class="stat-value js-countup" data-target="<?php echo (int) $upcoming; ?>">0</div>
            </div>
            <div class="stat-card js-reveal">
                <div class="stat-label">Latest Weight</div>
                <?php if ($latest_weight): ?>
                    <div class="stat-value js-countup" data-target="<?php echo htmlspecialchars($latest_weight['weight_kg']); ?>" data-decimals="1" data-suffix=" kg">0 kg</div>
                <?php else: ?>
                    <div class="stat-value">—</div>
                <?php endif; ?>
                <div class="stat-sub"><?php echo $latest_weight ? htmlspecialchars($latest_weight['log_date']) : "No logs yet"; ?></div>
            </div>
            <div class="stat-card js-reveal">
                <div class="stat-label">My Trainer</div>
                <?php if ($my_trainer): ?>
                    <div class="stat-value" style="font-size:22px;"><?php echo htmlspecialchars($my_trainer['full_name']); ?></div>
                    <div class="stat-sub"><?php echo htmlspecialchars($my_trainer['specialization']); ?></div>
                <?php else: ?>
                    <div class="stat-value" style="font-size:18px; color:var(--ink-dim);">Not assigned</div>
                    <div class="stat-sub"><a href="trainers.php">Choose one &rarr;</a></div>
                <?php endif; ?>
            </div>
        </div>

        <h3>Today's Calories</h3>
        <div class="cal-strip">
            <div class="cal-block burn">
                <div class="v js-countup" data-target="<?php echo (float) $cal_burned_today; ?>" data-decimals="0">0</div>
                <div class="l">Burned (Workouts)</div>
            </div>
            <div class="cal-block intake">
                <div class="v js-countup" data-target="<?php echo (float) $cal_in_today; ?>" data-decimals="0">0</div>
                <div class="l">Consumed (Meals)</div>
            </div>
            <div class="cal-block">
                <div class="v js-countup" data-target="<?php echo (float) ($cal_in_today - $cal_burned_today); ?>" data-decimals="0">0</div>
                <div class="l">Net Calories</div>
            </div>
        </div>
        <p class="hint"><a href="workouts.php">Log a workout</a> &middot; <a href="nutrition.php">Log a meal</a></p>

        <h3>Gym Floor Status</h3>
        <?php if ($open_session): ?>
            <div class="alert alert-success">
                You checked in at <?php echo htmlspecialchars($open_session['check_in']); ?> and haven't checked out yet.
                <a href="attendance.php">Check out now</a>.
            </div>
        <?php else: ?>
            <p>You're not currently checked in. <a href="attendance.php">Check in</a> when you arrive at the gym.</p>
        <?php endif; ?>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
