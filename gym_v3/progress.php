<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $log_date  = $_POST['log_date'];
    $weight    = floatval($_POST['weight_kg']);
    $body_fat  = $_POST['body_fat_percent'] !== "" ? floatval($_POST['body_fat_percent']) : null;
    $notes     = trim($_POST['notes']);

    if ($log_date === "" || $weight <= 0) {
        $error = "Please provide at least a valid date and weight.";
    } else {
        $stmt = $conn->prepare("INSERT INTO progress_logs (member_id, log_date, weight_kg, body_fat_percent, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdds", $member_id, $log_date, $weight, $body_fat, $notes);
        if ($stmt->execute()) {
            $success = "Progress logged!";
        } else {
            $error = "Could not save the log. Try again.";
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare("SELECT log_date, weight_kg, body_fat_percent, notes FROM progress_logs WHERE member_id = ? ORDER BY log_date DESC");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$logs = $stmt->get_result();

$first_last = $conn->prepare("
    SELECT
      (SELECT weight_kg FROM progress_logs WHERE member_id = ? ORDER BY log_date ASC LIMIT 1) AS first_weight,
      (SELECT weight_kg FROM progress_logs WHERE member_id = ? ORDER BY log_date DESC LIMIT 1) AS last_weight
");
$first_last->bind_param("ii", $member_id, $member_id);
$first_last->execute();
$summary = $first_last->get_result()->fetch_assoc();
$first_last->close();

// last 10 logs in chronological order, for the trend chart
$chart_stmt = $conn->prepare("
    SELECT log_date, weight_kg FROM (
        SELECT log_date, weight_kg FROM progress_logs WHERE member_id = ? ORDER BY log_date DESC LIMIT 10
    ) recent ORDER BY log_date ASC
");
$chart_stmt->bind_param("i", $member_id);
$chart_stmt->execute();
$chart_rows = $chart_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$chart_stmt->close();

$chart_max = 0; $chart_min = null;
foreach ($chart_rows as $row) {
    $chart_max = max($chart_max, $row['weight_kg']);
    $chart_min = ($chart_min === null) ? $row['weight_kg'] : min($chart_min, $row['weight_kg']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Progress Tracker - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h2>Progress Tracker</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($summary && $summary['first_weight'] !== null && $summary['first_weight'] != $summary['last_weight']): ?>
            <?php $diff = $summary['last_weight'] - $summary['first_weight']; ?>
            <p><strong>Overall change:</strong>
                <?php echo ($diff > 0 ? "+" : "") . number_format($diff, 1); ?> kg since your first log.
            </p>
        <?php endif; ?>

        <?php if (count($chart_rows) >= 2): ?>
            <h3>Weight Trend</h3>
            <div class="chart-wrap">
                <?php foreach ($chart_rows as $row):
                    $range = ($chart_max - $chart_min) ?: 1;
                    $pct = 20 + (($row['weight_kg'] - $chart_min) / $range) * 80; // keep bars visible even near the min
                ?>
                    <div class="chart-bar">
                        <div class="chart-bar-value"><?php echo htmlspecialchars($row['weight_kg']); ?></div>
                        <div class="chart-bar-track">
                            <div class="chart-bar-fill" data-height="<?php echo $pct; ?>%"></div>
                        </div>
                        <div class="chart-bar-label"><?php echo date('d M', strtotime($row['log_date'])); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="progress.php" class="inline-form">
            <label>Date</label>
            <input type="date" name="log_date" value="<?php echo date('Y-m-d'); ?>" required>

            <label>Weight (kg)</label>
            <input type="number" step="0.1" name="weight_kg" required>

            <label>Body Fat %</label>
            <input type="number" step="0.1" name="body_fat_percent">

            <label>Notes</label>
            <input type="text" name="notes" placeholder="optional">

            <button type="submit">Add Log</button>
        </form>

        <h3>History</h3>
        <?php if ($logs->num_rows > 0): ?>
            <div class="table-wrap">
<table>
                <tr>
                    <th>Date</th>
                    <th>Weight (kg)</th>
                    <th>Body Fat %</th>
                    <th>Notes</th>
                </tr>
                <?php while ($l = $logs->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($l['log_date']); ?></td>
                        <td><?php echo htmlspecialchars($l['weight_kg']); ?></td>
                        <td><?php echo $l['body_fat_percent'] !== null ? htmlspecialchars($l['body_fat_percent']) : "—"; ?></td>
                        <td><?php echo htmlspecialchars($l['notes']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
</div>
        <?php else: ?>
            <p>No progress logs yet. Add your first one above.</p>
        <?php endif; ?>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
