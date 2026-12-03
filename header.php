<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$roleLabel = $_SESSION['role'] ?? '';
$userEmail = $_SESSION['email'] ?? '';
$isAdmin = $roleLabel === 'admin';
$navFile = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $isAdmin ? 'body-admin' : '' ?>">
    <header>
        <div>
            <?php if ($isAdmin): ?>
                <a href="admindashboard.php" class="brand">student management system</a>
            <?php else: ?>
                student management system
            <?php endif; ?>
        </div>
        <div class="profile">
            <span><?= htmlspecialchars($userEmail . ' / ' . $roleLabel) ?></span>
            <?php if ($isAdmin): ?>
                <a href="admindashboard.php">dashboard</a>
            <?php endif; ?>
            <a href="logout.php">logout</a>
        </div>
    </header>

    <div class="layout<?= $isAdmin ? ' layout-with-aside' : '' ?>">
        <?php if ($isAdmin): ?>
            <?php include __DIR__ . '/adminnav.php'; ?>
        <?php endif; ?>
        <main class="main">
