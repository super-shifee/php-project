<?php
// dashboard.php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MeritTracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="container" style="padding-top: 5rem;">
        
        <div class="glass-panel" style="max-width: 800px; margin: 0 auto;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 2rem;">
                
                <div>
                    <h2>Hello, <?php echo htmlspecialchars($user['name']); ?></h2>
                    <p style="opacity: 0.8;">Father's Name: <?php echo htmlspecialchars($user['father_name']); ?></p>
                    <p style="opacity: 0.8;">Email: <?php echo htmlspecialchars($user['email']); ?></p>
                    
                    <div style="margin-top: 1.5rem;">
                        <span style="background: <?php echo $user['status'] == 'Hired' ? '#28a745' : '#ffc107'; ?>; padding: 0.5rem 1rem; border-radius: 20px; color: #fff; font-weight: 600;">
                            Status: <?php echo htmlspecialchars($user['status']); ?>
                        </span>
                    </div>

                    <div style="margin-top: 2rem;">
                        <?php if ($user['status'] !== 'Hired'): ?>
                            <a href="hired.php" class="btn btn-primary">I Got Hired!</a>
                        <?php else: ?>
                            <div style="background: rgba(40, 167, 69, 0.1); border: 1px solid #28a745; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                                <strong>Success!</strong> You have reported your employment at 
                                <?php echo htmlspecialchars($user['hired_organization']); ?>.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="text-align: center;">
                    <canvas id="qr-code"></canvas>
                    <p style="margin-top: 0.5rem; font-size: 0.9rem; opacity: 0.7;">Your Unique Identity</p>
                </div>
            </div>
        </div>

    </main>

    <script>
        (function() {
            var qr = new QRious({
                element: document.getElementById('qr-code'),
                value: 'USER:<?php echo $user['id']; ?>-HASH:<?php echo substr($user['password_hash'], 0, 10); ?>',
                size: 200,
                backgroundAlpha: 0,
                foreground: '#ffffff'
            });
        })();
    </script>
</body>
</html>
