<?php
include 'includes/auth.php';
require_staff();
include 'includes/db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$sql = "
    SELECT m.id, m.full_name, m.email, m.phone, m.gender, m.join_date,
           p.plan_name,
           (SELECT t.full_name FROM trainer_assignments ta JOIN trainers t ON ta.trainer_id = t.id WHERE ta.member_id = m.id AND ta.status = 'Active' LIMIT 1) AS trainer_name
    FROM members m
    JOIN membership_plans p ON m.plan_id = p.id
";
if ($search !== "") {
    $sql .= " WHERE m.full_name LIKE ? OR m.email LIKE ? OR p.plan_name LIKE ? ";
}
$sql .= " ORDER BY m.join_date DESC";

$stmt = $conn->prepare($sql);
if ($search !== "") {
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
}
$stmt->execute();
$members = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Members - FitX Staff</title>
    <?php include 'includes/head-assets.php'; ?>
</head>
<body class="theme-staff">
    <div class="staff-shell">
        <?php include 'includes/sidebar.php'; ?>
        <div class="staff-main">
            <div class="container">
                <h2>Members</h2>
                <p>Everyone registered on the member portal.</p>

                <form method="GET" action="members.php" style="margin-bottom:15px;">
                    <input type="text" name="search" placeholder="Search by name, email, or plan"
                           value="<?php echo htmlspecialchars($search); ?>" style="width:60%; display:inline-block;">
                    <button type="submit" style="margin-top:0;">Search</button>
                </form>

                <div class="table-wrap">
                <table>
                    <tr>
                        <th>Name</th><th>Email</th><th>Phone</th><th>Plan</th><th>Trainer</th><th>Joined</th>
                    </tr>
                    <?php while ($m = $members->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($m['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($m['email']); ?></td>
                            <td><?php echo htmlspecialchars($m['phone']); ?></td>
                            <td><?php echo htmlspecialchars($m['plan_name']); ?></td>
                            <td><?php echo $m['trainer_name'] ? htmlspecialchars($m['trainer_name']) : "—"; ?></td>
                            <td><?php echo htmlspecialchars($m['join_date']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>
            </div>
        </div>
    </div>
    <script src="../app.js"></script>
</body>
</html>
