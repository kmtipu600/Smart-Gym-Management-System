<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exercise_id = intval($_POST['exercise_id']);
    $log_date    = $_POST['log_date'];
    $duration    = intval($_POST['duration_mins']);
    $sets        = $_POST['sets'] !== "" ? intval($_POST['sets']) : null;
    $reps        = $_POST['reps'] !== "" ? intval($_POST['reps']) : null;

    if ($exercise_id <= 0 || $log_date === "" || $duration <= 0) {
        $error = "Please choose an exercise, date, and duration.";
    } else {
        // look up the calorie rate and calculate calories burned at log time
        $rate_stmt = $conn->prepare("SELECT calories_per_min FROM exercises WHERE id = ?");
        $rate_stmt->bind_param("i", $exercise_id);
        $rate_stmt->execute();
        $rate = $rate_stmt->get_result()->fetch_assoc()['calories_per_min'];
        $rate_stmt->close();

        $calories = round($rate * $duration, 1);

        $stmt = $conn->prepare("INSERT INTO workout_entries (member_id, exercise_id, log_date, sets, reps, duration_mins, calories_burned) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisiiid", $member_id, $exercise_id, $log_date, $sets, $reps, $duration, $calories);
        if ($stmt->execute()) {
            $success = "Logged! Burned approximately " . $calories . " kcal.";
        } else {
            $error = "Could not save the entry. Try again.";
        }
        $stmt->close();
    }
}

$exercises = $conn->query("SELECT id, exercise_name, category, target_muscle, calories_per_min FROM exercises ORDER BY category, exercise_name");

// history grouped by date (last 30 entries)
$hist_stmt = $conn->prepare("
    SELECT w.log_date, w.duration_mins, w.sets, w.reps, w.calories_burned,
           e.exercise_name, e.category
    FROM workout_entries w
    JOIN exercises e ON w.exercise_id = e.id
    WHERE w.member_id = ?
    ORDER BY w.log_date DESC, w.id DESC
    LIMIT 30
");
$hist_stmt->bind_param("i", $member_id);
$hist_stmt->execute();
$history_rows = $hist_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$hist_stmt->close();

$grouped = [];
foreach ($history_rows as $row) {
    $grouped[$row['log_date']][] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Workout Log - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <div class="page-hero" style="background-image:url('https://images.pexels.com/photos/28636776/pexels-photo-28636776.jpeg?auto=compress&cs=tinysrgb&w=1200');">
            <div class="page-hero-title">
                <h2>Workout Log</h2>
                <p>Log what you trained today — calories are calculated automatically.</p>
            </div>
        </div>

        <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

        <form method="POST" action="workouts.php" class="inline-form">
            <label>Exercise</label>
            <select name="exercise_id" required>
                <option value="">-- Select --</option>
                <?php $exercises->data_seek(0); while ($ex = $exercises->fetch_assoc()): ?>
                    <option value="<?php echo $ex['id']; ?>">
                        <?php echo htmlspecialchars($ex['exercise_name']); ?> (<?php echo htmlspecialchars($ex['category']); ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Date</label>
            <input type="date" name="log_date" value="<?php echo date('Y-m-d'); ?>" required>

            <label>Duration (mins)</label>
            <input type="number" name="duration_mins" min="1" required style="width:100px;">

            <label>Sets</label>
            <input type="number" name="sets" min="0" style="width:80px;">

            <label>Reps</label>
            <input type="number" name="reps" min="0" style="width:80px;">

            <button type="submit">Log Workout</button>
        </form>

        <h3>Exercise Library</h3>
        <div class="table-wrap">
        <table>
            <tr><th>Exercise</th><th>Category</th><th>Target</th><th>Kcal / min</th></tr>
            <?php $exercises->data_seek(0); while ($ex = $exercises->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($ex['exercise_name']); ?></td>
                    <td><?php echo htmlspecialchars($ex['category']); ?></td>
                    <td><?php echo htmlspecialchars($ex['target_muscle']); ?></td>
                    <td><?php echo htmlspecialchars($ex['calories_per_min']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        </div>

        <h3>Recent Activity</h3>
        <?php if (count($grouped) > 0): ?>
            <?php foreach ($grouped as $date => $entries): ?>
                <div class="timeline-day">
                    <div class="day-label"><?php echo date('l, d M Y', strtotime($date)); ?></div>
                    <?php foreach ($entries as $e): ?>
                        <div class="timeline-entry">
                            <div>
                                <div class="te-name"><?php echo htmlspecialchars($e['exercise_name']); ?></div>
                                <div class="te-meta">
                                    <?php echo $e['duration_mins']; ?> min
                                    <?php if ($e['sets']): ?> &middot; <?php echo $e['sets']; ?> sets<?php endif; ?>
                                    <?php if ($e['reps']): ?> &times; <?php echo $e['reps']; ?> reps<?php endif; ?>
                                </div>
                            </div>
                            <div class="te-cal"><?php echo htmlspecialchars($e['calories_burned']); ?> kcal</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No workouts logged yet. Add your first one above.</p>
        <?php endif; ?>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
