<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$message = "";
$msg_type = "success";

// handle booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['schedule_id']) && isset($_POST['booking_date'])) {
    $schedule_id  = intval($_POST['schedule_id']);
    $booking_date = $_POST['booking_date'];

    $sched_stmt = $conn->prepare("SELECT class_name, day_of_week, capacity FROM class_schedule WHERE id = ?");
    $sched_stmt->bind_param("i", $schedule_id);
    $sched_stmt->execute();
    $sched = $sched_stmt->get_result()->fetch_assoc();
    $sched_stmt->close();

    if (!$sched) {
        $message = "Class not found.";
        $msg_type = "error";
    } elseif (strtotime($booking_date) < strtotime(date('Y-m-d'))) {
        $message = "Please choose today or a future date.";
        $msg_type = "error";
    } elseif (date('l', strtotime($booking_date)) !== $sched['day_of_week']) {
        $message = "That date is a " . date('l', strtotime($booking_date)) . ", but " . htmlspecialchars($sched['class_name']) . " runs on " . $sched['day_of_week'] . ". Pick a matching date.";
        $msg_type = "error";
    } else {
        // check capacity for that specific date
        $cnt_stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM bookings WHERE schedule_id = ? AND booking_date = ? AND status != 'Cancelled'");
        $cnt_stmt->bind_param("is", $schedule_id, $booking_date);
        $cnt_stmt->execute();
        $seats_taken = $cnt_stmt->get_result()->fetch_assoc()['cnt'];
        $cnt_stmt->close();

        if ($seats_taken >= $sched['capacity']) {
            $message = "That session is fully booked. Try another date.";
            $msg_type = "error";
        } else {
            $ins = $conn->prepare("INSERT INTO bookings (member_id, schedule_id, booking_date) VALUES (?, ?, ?)");
            $ins->bind_param("iis", $member_id, $schedule_id, $booking_date);
            if ($ins->execute()) {
                $message = "Booked " . htmlspecialchars($sched['class_name']) . " on " . htmlspecialchars($booking_date) . "!";
            } else {
                $message = "You've already booked this session, or something went wrong.";
                $msg_type = "error";
            }
            $ins->close();
        }
    }
}

// weekly schedule with trainer name (JOIN)
$sql = "
    SELECT cs.id, cs.class_name, cs.day_of_week, cs.start_time, cs.end_time, cs.capacity, t.full_name AS trainer_name
    FROM class_schedule cs
    JOIN trainers t ON cs.trainer_id = t.id
    ORDER BY FIELD(cs.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), cs.start_time
";
$schedule = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Class Schedule - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h2>Weekly Class Schedule</h2>
        <p class="hint">Pick a date that matches the class's weekday.</p>


        <?php if ($message): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-wrap">
<table>
            <tr>
                <th>Day</th>
                <th>Class</th>
                <th>Time</th>
                <th>Trainer</th>
                <th>Capacity</th>
                <th>Book</th>
            </tr>
            <?php while ($row = $schedule->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['day_of_week']); ?></td>
                    <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                    <td><?php echo substr($row['start_time'],0,5) . " - " . substr($row['end_time'],0,5); ?></td>
                    <td><?php echo htmlspecialchars($row['trainer_name']); ?></td>
                    <td><?php echo $row['capacity']; ?></td>
                    <td>
                        <form method="POST" action="schedule.php" style="margin:0; display:flex; gap:6px;">
                            <input type="hidden" name="schedule_id" value="<?php echo $row['id']; ?>">
                            <input type="date" name="booking_date" required style="width:140px;">
                            <button type="submit" class="btn-small">Book</button>
                        </form>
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
