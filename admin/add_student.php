<?php
require_once '../includes/db.php'; if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }
$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']); $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT); $name = trim($_POST['name']); $roll_no = trim($_POST['roll_no']); $department = trim($_POST['department']); $house = trim($_POST['house']);
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')"); $stmt->execute([$username, $password]); $userId = $pdo->lastInsertId();
        $stmt2 = $pdo->prepare("INSERT INTO students (user_id, name, roll_no, department, house) VALUES (?, ?, ?, ?, ?)"); $stmt2->execute([$userId, $name, $roll_no, $department, $house]);
        $pdo->commit(); $msg = "Student account profile built successfully!";
    } catch (Exception $e) { $pdo->rollBack(); $err = "Execution error: " . $e->getMessage(); }
}
include_once '../includes/header.php';
?>
<h2>Register New Student</h2><br>
<?php if($msg): ?> <div class="alert alert-success"><?php echo $msg; ?></div> <?php endif; ?>
<?php if($err): ?> <div class="alert alert-danger"><?php echo $err; ?></div> <?php endif; ?>
<form action="add_student.php" method="POST" style="background: white; padding: 2rem; border-radius: 8px;">
    <div class="form-group"><label>Account Username</label><input type="text" name="username" required></div>
    <div class="form-group"><label>Account Password</label><input type="password" name="password" required></div>
    <div class="form-group"><label>Full Name</label><input type="text" name="name" required></div>
    <div class="form-group"><label>University Roll Number</label><input type="text" name="roll_no" required></div>
    <div class="form-group"><label>Department / Stream</label><input type="text" name="department" required></div>
    <div class="form-group"><label>Assigned House</label><select name="house" required><option value="Red">Red Titans</option><option value="Blue">Blue Guardians</option><option value="Green">Green Warriors</option><option value="Yellow">Yellow Knights</option></select></div>
    <button type="submit">Complete Registration</button>
</form>
<?php include_once '../includes/footer.php'; ?>
