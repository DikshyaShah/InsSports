<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
$houseStandings = $pdo->query("SELECT s.house, SUM(p.points_awarded) as total_points FROM students s LEFT JOIN points p ON s.id = p.student_id GROUP BY s.house ORDER BY total_points DESC")->fetchAll();
include_once '../includes/header.php';
?>
<h2>Overall House Championship Leaderboard</h2>
<table>
    <thead><tr><th>Rank Position</th><th>House Guild Name</th><th>Consolidated Points</th></tr></thead>
    <tbody>
        <?php $rank = 1; foreach($houseStandings as $standing): ?>
        <tr><td><strong># <?php echo $rank++; ?></strong></td><td><?php echo htmlspecialchars($standing['house']); ?></td><td><strong><?php echo (int)$standing['total_points']; ?> pts</strong></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include_once '../includes/footer.php'; ?>
