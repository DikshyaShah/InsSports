<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspiria Sports Management</title>
    <link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">Inspiria Sports</div>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="../admin/dashboard.php">Dashboard</a><a href="../admin/leaderboard.php">Leaderboard</a>
                <?php else: ?>
                    <a href="../student/profile.php">Profile</a><a href="../student/performance.php">My Performance</a>
                <?php endif; ?>
                <a href="../logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="../login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
