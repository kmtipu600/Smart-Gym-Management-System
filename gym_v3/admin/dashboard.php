<?php
include 'includes/auth.php';
require_staff();
include 'includes/db.php';

$total_revenue = $conn->query("SELECT SUM(amount) AS total FROM payments")->fetch_assoc()['total'];
$total_members = $conn->query("SELECT COUNT(*) AS cnt FROM members")->fetch_assoc()['cnt'];
$today_checkins = $conn->query("SELECT COUNT(*) AS cnt FROM attendance WHERE DATE(check_in) = CURDATE()")->fetch_assoc()['cnt'];
$active_now = $conn->query("SELECT COUNT(*) AS cnt FROM attendance WHERE check_out IS NULL")->fetch_assoc()['cnt'];
$upcoming_bookings = $conn->query("SELECT COUNT(*) AS cnt FROM bookings WHERE status='Booked' AND booking_date >= CURDATE()")->fetch_assoc()['cnt'];
$active_trainer_assignments = $conn->query("SELECT COUNT(*) AS cnt FROM trainer_assignments WHERE status='Active'")->fetch_assoc()['cnt'];

$revenue_by_plan = $conn->query("
    SELECT p.plan_name, COUNT(pay.id) AS payment_count, SUM(pay.amount) AS total
    FROM payments pay
    JOIN membership_plans p ON pay.plan_id = p.id
    GROUP BY p.plan_name
    ORDER BY total DESC
");

$recent_signups = $conn->query("
    SELECT m.full_name, m.email, m.join_date, p.plan_name
    FROM members m JOIN membership_plans p ON m.plan_id = p.id
    ORDER BY m.join_date DESC LIMIT 6
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Overview - FitX Staff</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="staff-shell">
        <?php include 'includes/sidebar.php'; ?>
        <div class="staff-main">
            <div class="container">
                <h2>Overview</h2>
                <p>Live numbers across the whole gym.</p>

                <div class="stat-grid">
                    <div class="stat-card js-reveal">
                        <div class="stat-label">Total Members</div>
                        <div class="stat-value js-countup" data-target="<?php echo (int) $total_members; ?>">0</div>
                    </div>
                    <div class="stat-card js-reveal">
                        <div class="stat-label">Total Revenue</div>
                        <div class="stat-value js-countup" data-prefix="৳" data-decimals="2" data-target="<?php echo (float) ($total_revenue ?: 0); ?>">৳0.00</div>
                    </div>
                    <div class="stat-card js-reveal">
                        <div class="stat-label">Check-Ins Today</div>
                        <div class="stat-value js-countup" data-target="<?php echo (int) $today_checkins; ?>">0</div>
                    </div>
                    <div class="stat-card js-reveal">
                        <div class="stat-label">On The Floor Now</div>
                        <div class="stat-value js-countup" data-target="<?php echo (int) $active_now; ?>">0</div>
                    </div>
                    <div class="stat-card js-reveal">
                        <div class="stat-label">Upcoming Bookings</div>
                        <div class="stat-value js-countup" data-target="<?php echo (int) $upcoming_bookings; ?>">0</div>
                    </div>
                    <div class="stat-card js-reveal">
                        <div class="stat-label">Active Trainer Pairs</div>
                        <div class="stat-value js-countup" data-target="<?php echo (int) $active_trainer_assignments; ?>">0</div>
                    </div>
                </div>

                <h3>Revenue by Plan</h3>
                <div class="table-wrap">
                <table>
                    <tr><th>Plan</th><th>Payments</th><th>Total Revenue</th></tr>
                    <?php while ($r = $revenue_by_plan->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['plan_name']); ?></td>
                            <td><?php echo $r['payment_count']; ?></td>
                            <td>৳<?php echo number_format($r['total'], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>

                <h3>Recent Sign-Ups</h3>
                <div class="table-wrap">
                <table>
                    <tr><th>Name</th><th>Email</th><th>Plan</th><th>Joined</th></tr>
                    <?php while ($m = $recent_signups->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($m['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($m['email']); ?></td>
                            <td><?php echo htmlspecialchars($m['plan_name']); ?></td>
                            <td><?php echo htmlspecialchars($m['join_date']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>
            </div>
        </div>
    </div>
    <script src="../app.js"></script>
</body>
</html>
