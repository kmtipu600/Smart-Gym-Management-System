<?php
include 'includes/auth.php';
require_staff();
include 'includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['trainer_name']);
    $specialization = trim($_POST['specialization']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    if ($full_name !== "" && $specialization !== "") {
        $stmt = $conn->prepare("INSERT INTO trainers (full_name, specialization, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $specialization, $phone, $email);
        $stmt->execute();
        $stmt->close();
        $message = "Trainer added.";
    }
}

$trainers = $conn->query("
    SELECT t.id, t.full_name, t.specialization, t.phone, t.email,
           (SELECT COUNT(*) FROM trainer_assignments ta WHERE ta.trainer_id = t.id AND ta.status='Active') AS clients,
           (SELECT COUNT(*) FROM class_schedule cs WHERE cs.trainer_id = t.id) AS classes
    FROM trainers t ORDER BY t.full_name
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Trainers - FitX Staff</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="staff-shell">
        <?php include 'includes/sidebar.php'; ?>
        <div class="staff-main">
            <div class="container">
                <h2>Trainers</h2>
                <p>Manage the trainer roster.</p>

                <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

                <div class="table-wrap">
                <table>
                    <tr><th>Name</th><th>Specialization</th><th>Contact</th><th>Active Clients</th><th>Classes</th></tr>
                    <?php while ($t = $trainers->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($t['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($t['specialization']); ?></td>
                            <td><?php echo htmlspecialchars($t['phone']); ?><br><?php echo htmlspecialchars($t['email']); ?></td>
                            <td><?php echo $t['clients']; ?></td>
                            <td><?php echo $t['classes']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>

                <h3>Add a Trainer</h3>
                <form method="POST" action="trainers.php" class="inline-form">
                    <label>Name</label>
                    <input type="text" name="trainer_name" required>
                    <label>Specialization</label>
                    <input type="text" name="specialization" required>
                    <label>Phone</label>
                    <input type="text" name="phone">
                    <label>Email</label>
                    <input type="email" name="email">
                    <button type="submit">Add Trainer</button>
                </form>
            </div>
        </div>
    </div>
    <script src="../app.js"></script>
</body>
</html>
