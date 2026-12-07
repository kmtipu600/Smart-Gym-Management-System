<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$message = "";

// check for an open session
$stmt = $conn->prepare("SELECT id FROM attendance WHERE member_id = ? AND check_out IS NULL");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$open_session = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'check_in' && !$open_session) {
        $stmt = $conn->prepare("INSERT INTO attendance (member_id, check_in) VALUES (?, NOW())");
        $stmt->bind_param("i", $member_id);
        $stmt->execute();
        $stmt->close();
        $message = "Checked in. Have a great workout!";
    } elseif (isset($_POST['action']) && $_POST['action'] === 'check_out' && $open_session) {
        $stmt = $conn->prepare("UPDATE attendance SET check_out = NOW() WHERE id = ?");
        $stmt->bind_param("i", $open_session['id']);
        $stmt->execute();
        $stmt->close();
        $message = "Checked out. Nice work today!";
    }
    // refresh state after the action
    $stmt = $conn->prepare("SELECT id FROM attendance WHERE member_id = ? AND check_out IS NULL");
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $open_session = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// attendance history with computed duration
$stmt = $conn->prepare("
    SELECT check_in, check_out,
           TIMESTAMPDIFF(MINUTE, check_in, check_out) AS duration_mins
    FROM attendance
    WHERE member_id = ?
    ORDER BY check_in DESC
    LIMIT 20
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$history = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Check In/Out - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h2>Gym Floor Check-In</h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($open_session): ?>
            <p>You are currently <strong>checked in</strong>.</p>
            <form method="POST" action="attendance.php">
                <input type="hidden" name="action" value="check_out">
                <button type="submit">Check Out</button>
            </form>
        <?php else: ?>
            <p>You are currently <strong>checked out</strong>.</p>
            <form method="POST" action="attendance.php">
                <input type="hidden" name="action" value="check_in">
                <button type="submit">Check In</button>
            </form>
        <?php endif; ?>

        <h3>Recent Visits</h3>
        <?php if ($history->num_rows > 0): ?>
            <div class="table-wrap">
<table>
                <tr>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Duration</th>
                </tr>
                <?php while ($h = $history->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($h['check_in']); ?></td>
                        <td><?php echo $h['check_out'] ? htmlspecialchars($h['check_out']) : "In progress"; ?></td>
                        <td><?php echo $h['duration_mins'] !== null ? $h['duration_mins'] . " min" : "—"; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
</div>
        <?php else: ?>
            <p>No visits recorded yet.</p>
        <?php endif; ?>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
