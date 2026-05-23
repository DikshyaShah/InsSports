<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
if (isset($_GET['delete'])) { $id = (int)$_GET['delete']; $stmt = $pdo->prepare("DELETE FROM users WHERE id = (SELECT user_id FROM students WHERE id = ?)"); $stmt->execute([$id]); header('Location: manage_students.php'); exit; }
$students = $pdo->query("SELECT * FROM students ORDER BY house, name ASC")->fetchAll();
include_once '../includes/header.php';
?>
<h2>Enrolled Sports Roster</h2>
<table>
    <thead><tr><th>Name</th><th>Roll No</th><th>Department</th><th>House Team</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach($students as $s): ?>
        <tr><td><?php echo htmlspecialchars($s['name']); ?></td><td><?php echo htmlspecialchars($s['roll_no']); ?></td><td><?php echo htmlspecialchars($s['department']); ?></td><td><strong><?php echo htmlspecialchars($s['house']); ?></strong></td><td><a href="manage_students.php?delete=<?php echo $s['id']; ?>" class="btn btn-logout delete-action">Expel</a></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include_once '../includes/footer.php'; ?>
