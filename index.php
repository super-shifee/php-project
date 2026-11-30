<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merit & Transparency Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Pre-loading for stats if needed later -->
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="container">
        <section class="hero">
            <h1>Promoting Merit. <br>Exposing Inequality.</h1>
            <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">
                A safe, anonymous platform to report unfair recruitment practices and demand accountability through transparency.
            </p>
            <div class="cta-buttons">
                <a href="submit.php" class="btn btn-primary">Submit a Report</a>
                <a href="stats.php" class="btn btn-outline" style="margin-left: 1rem;">View Statistics</a>
            </div>
        </section>

        <section class="features-grid">
            <div class="glass-panel">
                <h3>🔍 Transparent Reporting</h3>
                <p>Share your recruitment experience anonymously. We collect data on qualifications, exam results, and final outcomes to spot patterns.</p>
            </div>
            <div class="glass-panel">
                <h3>📊 Data-Driven Insights</h3>
                <p>We analyze aggregate data to highlight sectors where merit is ignored and nepotism thrives.</p>
            </div>
            <div class="glass-panel">
                <h3>🛡️ Safe & Secure</h3>
                <p>No names. No individual accusations. Just statistical evidence to push for systemic change.</p>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Merit & Transparency Platform. Not for profit. For Justice.</p>
    </footer>

</body>
</html>
