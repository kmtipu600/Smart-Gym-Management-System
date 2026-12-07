<?php
include 'includes/auth.php';
require_staff();
include 'includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exercise_name = trim($_POST['exercise_name']);
    $category = $_POST['category'];
    $target = trim($_POST['target_muscle']);
    $rate = floatval($_POST['calories_per_min']);

    if ($exercise_name !== "" && $rate > 0) {
        $stmt = $conn->prepare("INSERT INTO exercises (exercise_name, category, target_muscle, calories_per_min) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $exercise_name, $category, $target, $rate);
        $stmt->execute();
        $stmt->close();
        $message = "Exercise added.";
    }
}

$exercises = $conn->query("SELECT id, exercise_name, category, target_muscle, calories_per_min FROM exercises ORDER BY category, exercise_name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exercise Library - FitX Staff</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="staff-shell">
        <?php include 'includes/sidebar.php'; ?>
        <div class="staff-main">
            <div class="container">
                <h2>Exercise Library</h2>
                <p>These items appear in every member's Workout Log.</p>

                <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

                <div class="table-wrap">
                <table>
                    <tr><th>Exercise</th><th>Category</th><th>Target Muscle</th><th>Kcal / min</th></tr>
                    <?php while ($e = $exercises->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($e['exercise_name']); ?></td>
                            <td><?php echo htmlspecialchars($e['category']); ?></td>
                            <td><?php echo htmlspecialchars($e['target_muscle']); ?></td>
                            <td><?php echo htmlspecialchars($e['calories_per_min']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>

                <h3>Add an Exercise</h3>
                <form method="POST" action="exercises.php" class="inline-form">
                    <label>Exercise Name</label>
                    <input type="text" name="exercise_name" required>
                    <label>Category</label>
                    <select name="category" required>
                        <option value="Strength">Strength</option>
                        <option value="Cardio">Cardio</option>
                        <option value="Flexibility">Flexibility</option>
                        <option value="HIIT">HIIT</option>
                    </select>
                    <label>Target Muscle</label>
                    <input type="text" name="target_muscle" placeholder="e.g. Legs">
                    <label>Kcal / min</label>
                    <input type="number" step="0.1" name="calories_per_min" required style="width:100px;">
                    <button type="submit">Add Exercise</button>
                </form>
            </div>
        </div>
    </div>
    <script src="../app.js"></script>
</body>
</html>
