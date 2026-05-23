<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') { header('Location: ../login.php'); exit; }
$stmt = $pdo->prepare("SELECT e.event_name, e.sport_type, p.points_awarded, p.position FROM points p JOIN events e ON p.event_id = e.id WHERE p.student_id = (SELECT id FROM students WHERE user_id = ?) ORDER BY p.date_assigned DESC");
$stmt->execute([$_SESSION['user_id']]); $history = $stmt->fetchAll();
include_once '../includes/header.php';
?>
<h2>Personal Performance Record</h2>
<table>
    <thead><tr><th>Event</th><th>Sport Arena</th><th>Placement</th><th>Points</th></tr></thead>
    <tbody>
        <?php if(count($history) === 0): ?><tr><td colspan="4" style="text-align:center;">No entries registered yet.</td></tr>
        <?php else: foreach($history as $row): ?>
        <tr><td><?php echo htmlspecialchars($row['event_name']); ?></td><td><?php echo htmlspecialchars($row['sport_type']); ?></td><td><?php echo htmlspecialchars($row['position']); ?></td><td><strong>+<?php echo $row['points_awarded']; ?></strong></td></tr>
        <?php endforeach; endif; ?>
    </tbody>
</table>
<?php include_once '../includes/footer.php'; ?>
