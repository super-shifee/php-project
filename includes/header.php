<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
?>
    <header class="glass-header">
        <div class="container navbar">
            <div class="logo">
                <h3>MeritTracker</h3>
            </div>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="stats.php">Statistics</a>
            <!-- <a href="analyze.php" style="color: #ffeb3b;">Check Fairness</a> -->
                
                <?php if ($is_logged_in): ?>
                    <a href="dashboard.php" class="btn btn-primary" style="margin-left: 1rem; color: var(--primary-color);">Dashboard</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-primary" style="margin-left: 1rem; color: var(--primary-color);">Join Talent Pool</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
