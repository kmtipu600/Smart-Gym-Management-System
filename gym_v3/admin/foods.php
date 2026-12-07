<?php
include 'includes/auth.php';
require_staff();
include 'includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $food_name = trim($_POST['food_name']);
    $serving = trim($_POST['serving_size']);
    $calories = floatval($_POST['calories_per_serving']);
    $protein = $_POST['protein_g'] !== "" ? floatval($_POST['protein_g']) : null;
    $carbs = $_POST['carbs_g'] !== "" ? floatval($_POST['carbs_g']) : null;
    $fat = $_POST['fat_g'] !== "" ? floatval($_POST['fat_g']) : null;

    if ($food_name !== "" && $serving !== "" && $calories > 0) {
        $stmt = $conn->prepare("INSERT INTO foods (food_name, serving_size, calories_per_serving, protein_g, carbs_g, fat_g) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdddd", $food_name, $serving, $calories, $protein, $carbs, $fat);
        $stmt->execute();
        $stmt->close();
        $message = "Food item added.";
    }
}

$foods = $conn->query("SELECT id, food_name, serving_size, calories_per_serving, protein_g, carbs_g, fat_g FROM foods ORDER BY food_name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Food Library - FitX Staff</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="staff-shell">
        <?php include 'includes/sidebar.php'; ?>
        <div class="staff-main">
            <div class="container">
                <h2>Food Library</h2>
                <p>These items appear in every member's Nutrition page.</p>

                <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

                <div class="table-wrap">
                <table>
                    <tr><th>Food</th><th>Serving</th><th>Kcal</th><th>Protein</th><th>Carbs</th><th>Fat</th></tr>
                    <?php while ($f = $foods->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($f['food_name']); ?></td>
                            <td><?php echo htmlspecialchars($f['serving_size']); ?></td>
                            <td><?php echo htmlspecialchars($f['calories_per_serving']); ?></td>
                            <td><?php echo htmlspecialchars($f['protein_g']); ?>g</td>
                            <td><?php echo htmlspecialchars($f['carbs_g']); ?>g</td>
                            <td><?php echo htmlspecialchars($f['fat_g']); ?>g</td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>

                <h3>Add a Food Item</h3>
                <form method="POST" action="foods.php" class="inline-form">
                    <label>Food Name</label>
                    <input type="text" name="food_name" required>
                    <label>Serving Size</label>
                    <input type="text" name="serving_size" placeholder="e.g. 1 cup (150g)" required>
                    <label>Calories</label>
                    <input type="number" step="0.1" name="calories_per_serving" required style="width:100px;">
                    <label>Protein (g)</label>
                    <input type="number" step="0.1" name="protein_g" style="width:90px;">
                    <label>Carbs (g)</label>
                    <input type="number" step="0.1" name="carbs_g" style="width:90px;">
                    <label>Fat (g)</label>
                    <input type="number" step="0.1" name="fat_g" style="width:90px;">
                    <button type="submit">Add Food</button>
                </form>
            </div>
        </div>
    </div>
    <script src="../app.js"></script>
</body>
</html>
