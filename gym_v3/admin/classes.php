<?php
include 'includes/auth.php';
require_staff();
include 'includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_name = trim($_POST['class_name']);
    $trainer_id = intval($_POST['trainer_id']);
    $day = $_POST['day_of_week'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];
    $capacity = intval($_POST['capacity']);
    if ($class_name !== "" && $trainer_id > 0 && $capacity > 0) {
        $stmt = $conn->prepare("INSERT INTO class_schedule (class_name, trainer_id, day_of_week, start_time, end_time, capacity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssi", $class_name, $trainer_id, $day, $start, $end, $capacity);
        $stmt->execute();
        $stmt->close();
        $message = "Class schedule slot added.";
    }
}

$schedule = $conn->query("
    SELECT cs.id, cs.class_name, cs.day_of_week, cs.start_time, cs.end_time, cs.capacity, t.full_name AS trainer_name,
           (SELECT COUNT(*) FROM bookings b WHERE b.schedule_id = cs.id AND b.status != 'Cancelled') AS total_bookings
    FROM class_schedule cs
    JOIN trainers t ON cs.trainer_id = t.id
    ORDER BY FIELD(cs.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), cs.start_time
");
$trainers = $conn->query("SELECT id, full_name FROM trainers ORDER BY full_name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Class Schedule - FitX Staff</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="staff-shell">
        <?php include 'includes/sidebar.php'; ?>
        <div class="staff-main">
            <div class="container">
                <h2>Class Schedule</h2>
                <p>Manage the weekly class slots members can book.</p>

                <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

                <div class="table-wrap">
                <table>
                    <tr><th>Day</th><th>Class</th><th>Time</th><th>Trainer</th><th>Capacity</th><th>Total Bookings</th></tr>
                    <?php while ($s = $schedule->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($s['day_of_week']); ?></td>
                            <td><?php echo htmlspecialchars($s['class_name']); ?></td>
                            <td><?php echo substr($s['start_time'],0,5) . " - " . substr($s['end_time'],0,5); ?></td>
                            <td><?php echo htmlspecialchars($s['trainer_name']); ?></td>
                            <td><?php echo $s['capacity']; ?></td>
                            <td><?php echo $s['total_bookings']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>

                <h3>Add a Class Slot</h3>
                <form method="POST" action="classes.php" class="inline-form">
                    <label>Class Name</label>
                    <input type="text" name="class_name" required>
                    <label>Trainer</label>
                    <select name="trainer_id" required>
                        <option value="">-- Select --</option>
                        <?php while ($t = $trainers->fetch_assoc()): ?>
                            <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['full_name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <label>Day</label>
                    <select name="day_of_week" required>
                        <?php foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                            <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Start Time</label>
                    <input type="time" name="start_time" required>
                    <label>End Time</label>
                    <input type="time" name="end_time" required>
                    <label>Capacity</label>
                    <input type="number" name="capacity" min="1" required>
                    <button type="submit">Add Class</button>
                </form>
            </div>
        </div>
    </div>
    <script src="../app.js"></script>
</body>
</html>
