<?php require_once 'includes/db.php'; include_once 'includes/header.php'; ?>
<div style="text-align: center; margin-top: 5rem;">
    <h1>Welcome to Inspiria Sports Management System</h1>
    <p style="margin: 1.5rem 0; color: #666;">Track student activities, view dynamic leaderboards, and coordinate sporting events seamlessly.</p>
    <?php if(!isset($_SESSION['user_id'])): ?><a href="login.php" class="btn">Access Portal</a>
    <?php else: ?><p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p><?php endif; ?>
</div>
<?php include_once 'includes/footer.php'; ?>
