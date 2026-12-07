<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$message = "";
$msg_type = "success";

// handle upgrade/change plan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan_id'])) {
    $plan_id = intval($_POST['plan_id']);

    $price_stmt = $conn->prepare("SELECT plan_name, price FROM membership_plans WHERE id = ?");
    $price_stmt->bind_param("i", $plan_id);
    $price_stmt->execute();
    $plan = $price_stmt->get_result()->fetch_assoc();
    $price_stmt->close();

    if ($plan) {
        // update member's plan
        $upd = $conn->prepare("UPDATE members SET plan_id = ? WHERE id = ?");
        $upd->bind_param("ii", $plan_id, $member_id);
        $upd->execute();
        $upd->close();

        // record the payment for the new plan
        $pay = $conn->prepare("INSERT INTO payments (member_id, plan_id, amount, payment_date, method) VALUES (?, ?, ?, CURDATE(), 'Card')");
        $pay->bind_param("iid", $member_id, $plan_id, $plan['price']);
        $pay->execute();
        $pay->close();

        $message = "Your plan has been changed to " . htmlspecialchars($plan['plan_name']) . ".";
    } else {
        $message = "Invalid plan selected.";
        $msg_type = "error";
    }
}

// current plan
$stmt = $conn->prepare("SELECT plan_id FROM members WHERE id = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$current_plan_id = $stmt->get_result()->fetch_assoc()['plan_id'];
$stmt->close();

$plans = $conn->query("SELECT id, plan_name, price, duration_days, class_limit_per_week FROM membership_plans ORDER BY price");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Membership Plans - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h2>Membership Plans</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-wrap">
<table>
            <tr>
                <th>Plan</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Class Limit / Week</th>
                <th>Status</th>
            </tr>
            <?php while ($p = $plans->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['plan_name']); ?></td>
                    <td>৳<?php echo number_format($p['price'], 2); ?></td>
                    <td><?php echo $p['duration_days']; ?> days</td>
                    <td><?php echo $p['class_limit_per_week'] >= 999 ? "Unlimited" : $p['class_limit_per_week']; ?></td>
                    <td>
                        <?php if ($p['id'] == $current_plan_id): ?>
                            <span class="badge">Current Plan</span>
                        <?php else: ?>
                            <form method="POST" action="plans.php" style="margin:0;" onsubmit="return confirm('Switch to this plan? A new payment record will be created.');">
                                <input type="hidden" name="plan_id" value="<?php echo $p['id']; ?>">
                                <button type="submit" class="btn-small">Switch / Upgrade</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
</div>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
