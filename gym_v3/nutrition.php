<?php
include 'includes/auth.php';
require_login();
include 'includes/db.php';

$member_id = $_SESSION['member_id'];
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['food_id'])) {
    $food_id    = intval($_POST['food_id']);
    $meal_type  = $_POST['meal_type'];
    $quantity   = floatval($_POST['quantity']);
    $log_date   = $_POST['log_date'] !== "" ? $_POST['log_date'] : date('Y-m-d');

    if ($food_id <= 0 || $quantity <= 0) {
        $error = "Please choose a food and a valid quantity.";
    } else {
        $food_stmt = $conn->prepare("SELECT calories_per_serving, food_name FROM foods WHERE id = ?");
        $food_stmt->bind_param("i", $food_id);
        $food_stmt->execute();
        $food = $food_stmt->get_result()->fetch_assoc();
        $food_stmt->close();

        $calories = round($food['calories_per_serving'] * $quantity, 1);

        $stmt = $conn->prepare("INSERT INTO diet_logs (member_id, food_id, log_date, meal_type, quantity, calories_consumed) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissdd", $member_id, $food_id, $log_date, $meal_type, $quantity, $calories);
        if ($stmt->execute()) {
            $success = "Logged " . htmlspecialchars($food['food_name']) . " (" . $calories . " kcal).";
        } else {
            $error = "Could not save the log. Try again.";
        }
        $stmt->close();
    }
}

$foods = $conn->query("SELECT id, food_name, serving_size, calories_per_serving, protein_g, carbs_g, fat_g FROM foods ORDER BY food_name");

// today's total
$today_stmt = $conn->prepare("SELECT COALESCE(SUM(calories_consumed),0) AS total FROM diet_logs WHERE member_id = ? AND log_date = CURDATE()");
$today_stmt->bind_param("i", $member_id);
$today_stmt->execute();
$today_total = $today_stmt->get_result()->fetch_assoc()['total'];
$today_stmt->close();

// history grouped by date (last 30 entries)
$hist_stmt = $conn->prepare("
    SELECT d.log_date, d.meal_type, d.quantity, d.calories_consumed, f.food_name, f.serving_size
    FROM diet_logs d
    JOIN foods f ON d.food_id = f.id
    WHERE d.member_id = ?
    ORDER BY d.log_date DESC, d.id DESC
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
    <title>Nutrition - FitX Gym</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <div class="page-hero" style="background-image:url('https://images.pexels.com/photos/6823336/pexels-photo-6823336.jpeg?auto=compress&cs=tinysrgb&w=1200');">
            <div class="page-hero-title">
                <h2>Nutrition</h2>
                <p>Pick a food, log a meal, track calories in.</p>
            </div>
        </div>

        <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

        <div class="cal-strip">
            <div class="cal-block intake">
                <div class="v js-countup" data-target="<?php echo (float) $today_total; ?>" data-decimals="0">0</div>
                <div class="l">Calories Today</div>
            </div>
        </div>

        <h3>Food Library</h3>
        <p class="hint">Select a food, set the quantity (in servings), choose a meal, and log it.</p>

        <div class="food-grid">
            <?php $foods->data_seek(0); while ($f = $foods->fetch_assoc()): ?>
                <div class="food-card">
                    <div class="fname"><?php echo htmlspecialchars($f['food_name']); ?></div>
                    <div class="fserving">per <?php echo htmlspecialchars($f['serving_size']); ?></div>
                    <div class="fcal"><?php echo htmlspecialchars($f['calories_per_serving']); ?> kcal</div>
                    <div class="fmacros">P <?php echo htmlspecialchars($f['protein_g']); ?>g &middot; C <?php echo htmlspecialchars($f['carbs_g']); ?>g &middot; F <?php echo htmlspecialchars($f['fat_g']); ?>g</div>

                    <form method="POST" action="nutrition.php">
                        <input type="hidden" name="food_id" value="<?php echo $f['id']; ?>">
                        <input type="hidden" name="log_date" value="<?php echo date('Y-m-d'); ?>">
                        <input type="number" name="quantity" value="1" min="0.5" step="0.5" style="width:60px;" title="Servings">
                        <select name="meal_type" style="width:auto;">
                            <option value="Breakfast">Breakfast</option>
                            <option value="Lunch">Lunch</option>
                            <option value="Dinner">Dinner</option>
                            <option value="Snack">Snack</option>
                        </select>
                        <button type="submit" class="btn-small">Log</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>

        <h3>Recent Meals</h3>
        <?php if (count($grouped) > 0): ?>
            <?php foreach ($grouped as $date => $entries): ?>
                <div class="timeline-day">
                    <div class="day-label"><?php echo date('l, d M Y', strtotime($date)); ?></div>
                    <?php foreach ($entries as $e): ?>
                        <div class="timeline-entry">
                            <div>
                                <div class="te-name"><?php echo htmlspecialchars($e['food_name']); ?></div>
                                <div class="te-meta"><?php echo htmlspecialchars($e['meal_type']); ?> &middot; <?php echo htmlspecialchars($e['quantity']); ?> &times; <?php echo htmlspecialchars($e['serving_size']); ?></div>
                            </div>
                            <div class="te-cal"><?php echo htmlspecialchars($e['calories_consumed']); ?> kcal</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No meals logged yet. Log your first one above.</p>
        <?php endif; ?>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="app.js"></script>
</body>
</html>
