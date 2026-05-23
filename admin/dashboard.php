<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
$studentCount = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$eventCount = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
include_once '../includes/header.php';
?>
<h2>Admin Central Command</h2><p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<div class="card-grid">
    <div class="card"><h3>Students Registered</h3><p style="font-size: 2rem; font-weight: bold; color: var(--secondary);"><?php echo $studentCount; ?></p></div>
    <div class="card"><h3>Active Events</h3><p style="font-size: 2rem; font-weight: bold; color: var(--success);"><?php echo $eventCount; ?></p></div>
</div>
<h3 style="margin-top: 2.5rem;">Quick Management Links</h3>
<div style="margin-top: 1rem; gap: 10px; display: flex; flex-wrap: wrap;">
    <a href="add_student.php" class="btn">Add New Student</a><a href="manage_students.php" class="btn">Manage Students</a><a href="add_event.php" class="btn">Create Event</a><a href="assign_points.php" class="btn">Score Performance</a><a href="leaderboard.php" class="btn">House Standings</a>
</div>
<?php include_once '../includes/footer.php'; ?>
