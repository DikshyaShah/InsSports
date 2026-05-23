<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = trim($_POST['event_name']); $event_date = $_POST['event_date']; $sport_type = trim($_POST['sport_type']);
    $stmt = $pdo->prepare("INSERT INTO events (event_name, event_date, sport_type) VALUES (?, ?, ?)");
    if($stmt->execute([$event_name, $event_date, $sport_type])) { $msg = "Sporting event logged successfully!"; }
}
include_once '../includes/header.php';
?>
<h2>Create Sports Event</h2><br>
<?php if($msg): ?> <div class="alert alert-success"><?php echo $msg; ?></div> <?php endif; ?>
<form action="add_event.php" method="POST" style="background: white; padding: 2rem; border-radius: 8px;">
    <div class="form-group"><label>Event Nomenclature</label><input type="text" name="event_name" placeholder="e.g. Inter-House Football" required></div>
    <div class="form-group"><label>Scheduled Execution Date</label><input type="date" name="event_date" required></div>
    <div class="form-group"><label>Sporting Category</label><input type="text" name="sport_type" placeholder="e.g., Football, Cricket" required></div>
    <button type="submit">Publish Event</button>
</form>
<?php include_once '../includes/footer.php'; ?>
