<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$message = "";

// cancel a booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $booking_id = intval($_POST['cancel_id']);
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND member_id = ? AND status = 'Booked'");
    $stmt->bind_param("ii", $booking_id, $member_id);
    $stmt->execute();
    $stmt->close();
    $message = "Booking cancelled.";
}

$stmt = $conn->prepare("
    SELECT b.id, b.booking_date, b.status, cs.class_name, cs.start_time, cs.end_time, t.full_name AS trainer_name
    FROM bookings b
    JOIN class_schedule cs ON b.schedule_id = cs.id
    JOIN trainers t ON cs.trainer_id = t.id
    WHERE b.member_id = ?
    ORDER BY b.booking_date DESC
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bookings - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h2>My Bookings</h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($bookings->num_rows > 0): ?>
            <div class="table-wrap">
<table>
                <tr>
                    <th>Class</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Trainer</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php while ($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['class_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
                        <td><?php echo substr($b['start_time'],0,5) . " - " . substr($b['end_time'],0,5); ?></td>
                        <td><?php echo htmlspecialchars($b['trainer_name']); ?></td>
                        <td><span class="badge badge-<?php echo strtolower($b['status']); ?>"><?php echo $b['status']; ?></span></td>
                        <td>
                            <?php if ($b['status'] === 'Booked' && strtotime($b['booking_date']) >= strtotime(date('Y-m-d'))): ?>
                                <form method="POST" action="bookings.php" style="margin:0;" onsubmit="return confirm('Cancel this booking?');">
                                    <input type="hidden" name="cancel_id" value="<?php echo $b['id']; ?>">
                                    <button type="submit" class="btn-small">Cancel</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
</div>
        <?php else: ?>
            <p>You haven't booked any classes yet. <a href="schedule.php">View the schedule</a>.</p>
        <?php endif; ?>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
