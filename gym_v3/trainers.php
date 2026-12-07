<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$message = "";

// hire / switch personal trainer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hire_trainer_id'])) {
    $trainer_id = intval($_POST['hire_trainer_id']);

    // end any current active assignment
    $end = $conn->prepare("UPDATE trainer_assignments SET status = 'Ended', ended_date = CURDATE() WHERE member_id = ? AND status = 'Active'");
    $end->bind_param("i", $member_id);
    $end->execute();
    $end->close();

    // create the new assignment
    $ins = $conn->prepare("INSERT INTO trainer_assignments (member_id, trainer_id, assigned_date) VALUES (?, ?, CURDATE())");
    $ins->bind_param("ii", $member_id, $trainer_id);
    $ins->execute();
    $ins->close();

    $message = "Trainer updated! Check your dashboard.";
}

// who is the member's current active trainer?
$cur = $conn->prepare("SELECT trainer_id FROM trainer_assignments WHERE member_id = ? AND status = 'Active'");
$cur->bind_param("i", $member_id);
$cur->execute();
$current = $cur->get_result()->fetch_assoc();
$current_trainer_id = $current ? $current['trainer_id'] : null;
$cur->close();

$sql = "
    SELECT t.id, t.full_name, t.specialization, t.phone, t.email,
           cs.class_name, cs.day_of_week, cs.start_time
    FROM trainers t
    LEFT JOIN class_schedule cs ON cs.trainer_id = t.id
    ORDER BY t.full_name, FIELD(cs.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')
";
$result = $conn->query($sql);

$trainers = [];
while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    if (!isset($trainers[$id])) {
        $trainers[$id] = [
            'full_name' => $row['full_name'],
            'specialization' => $row['specialization'],
            'phone' => $row['phone'],
            'email' => $row['email'],
            'classes' => []
        ];
    }
    if ($row['class_name']) {
        $trainers[$id]['classes'][] = $row['class_name'] . " · " . substr($row['day_of_week'],0,3) . " " . substr($row['start_time'],0,5);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Trainers - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <div class="page-hero" style="background-image:url('https://images.pexels.com/photos/39219660/pexels-photo-39219660.jpeg?auto=compress&cs=tinysrgb&w=1200');">
            <div class="page-hero-title">
                <h2>Our Trainers</h2>
                <p>Pick a personal trainer to guide your program.</p>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="trainer-grid">
            <?php foreach ($trainers as $id => $t):
                $initials = strtoupper(substr($t['full_name'], strpos($t['full_name'], ' ') !== false ? strpos($t['full_name'], ' ') + 1 : 0, 1));
                $is_current = ($id == $current_trainer_id);
            ?>
                <div class="trainer-card js-reveal">
                    <div class="trainer-avatar"><?php echo htmlspecialchars($initials); ?></div>
                    <h3><?php echo htmlspecialchars($t['full_name']); ?></h3>
                    <div class="spec"><?php echo htmlspecialchars($t['specialization']); ?></div>
                    <div class="meta">
                        <?php echo htmlspecialchars($t['phone']); ?><br>
                        <?php echo htmlspecialchars($t['email']); ?>
                    </div>
                    <div style="margin-top:10px;">
                        <?php foreach ($t['classes'] as $c): ?>
                            <span class="classes-tag"><?php echo htmlspecialchars($c); ?></span>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($is_current): ?>
                        <span class="badge" style="margin-top:14px; display:inline-block;">Your Trainer</span>
                    <?php else: ?>
                        <form method="POST" action="trainers.php" style="margin-top:14px;">
                            <input type="hidden" name="hire_trainer_id" value="<?php echo $id; ?>">
                            <button type="submit" class="btn-small">Choose as My Trainer</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
