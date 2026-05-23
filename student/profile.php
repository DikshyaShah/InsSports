<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') { header('Location: ../login.php'); exit; }
$stmt = $pdo->prepare("SELECT * FROM students WHERE user_id = ?"); $stmt->execute([$_SESSION['user_id']]); $profile = $stmt->fetch();
include_once '../includes/header.php';
?>
<h2>Athletic Student Profile</h2><br>
<div style="background: white; padding: 2rem; border-radius: 8px;">
    <p>Competitor: <strong><?php echo htmlspecialchars($profile['name']); ?></strong></p>
    <p>Roll Assignment: <strong><?php echo htmlspecialchars($profile['roll_no']); ?></strong></p>
    <p>Faculty Stream: <strong><?php echo htmlspecialchars($profile['department']); ?></strong></p>
    <p>House Alignment: <strong><?php echo htmlspecialchars($profile['house']); ?></strong></p>
</div>
<?php include_once '../includes/footer.php'; ?>
