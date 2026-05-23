<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id']; $event_id = $_POST['event_id']; $points = (int)$_POST['points_awarded']; $position = $_POST['position'];
    $stmt = $pdo->prepare("INSERT INTO points (student_id, event_id, points_awarded, position) VALUES (?, ?, ?, ?)");
    if($stmt->execute([$student_id, $event_id, $points, $position])) { $msg = "Scorecard entries logged securely."; }
}
$students = $pdo->query("SELECT id, name, roll_no FROM students ORDER BY name ASC")->fetchAll();
$events = $pdo->query("SELECT id, event_name FROM events ORDER BY event_date DESC")->fetchAll();
include_once '../includes/header.php';
?>
<h2>Scoreboard Performance Arbitrator</h2><br>
<?php if($msg): ?> <div class="alert alert-success"><?php echo $msg; ?></div> <?php endif; ?>
<form action="assign_points.php" method="POST" style="background: white; padding: 2rem; border-radius: 8px;">
    <div class="form-group"><label>Select Competitor</label><select name="student_id"><?php foreach($students as $s): ?><option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name'] . " (".$s['roll_no'].")"); ?></option><?php endforeach; ?></select></div>
    <div class="form-group"><label>Target Event Context</label><select name="event_id"><?php foreach($events as $e): ?><option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['event_name']); ?></option><?php endforeach; ?></select></div>
    <div class="form-group"><label>Points to Award</label><input type="number" name="points_awarded" required></div>
    <div class="form-group"><label>Ranking / Merit Bracket</label><input type="text" name="position" placeholder="e.g. 1st Place" required></div>
    <button type="submit">Verify & Save Score</button>
</form>
<?php include_once '../includes/footer.php'; ?>
