<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Merit & Transparency Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header class="glass-header">
        <div class="container navbar">
            <div class="logo">
                <h3>MeritTracker</h3>
            </div>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="stats.php">Statistics</a>
                <a href="analyze.php" style="color: #ffeb3b;">Check Fairness</a>
                <a href="about.php">About</a>
                <a href="submit.php" class="btn btn-primary" style="margin-left: 1rem; color: var(--primary-color);">Report Now</a>
            </nav>
        </div>
    </header>

    <main class="container" style="padding-top: 3rem;">
        <div class="glass-panel" style="max-width: 800px; margin: 0 auto;">
            <h1>About This Platform</h1>
            
            <section style="margin-bottom: 2rem;">
                <h3>Our Mission</h3>
                <p>
                    We believe that every qualified candidate deserves a fair chance. This platform was built to shine a light on recruitment processes that may lack transparency or fairness. By collecting anonymous data from job seekers, we aim to identify systemic issues and advocate for merit-based hiring.
                </p>
            </section>

            <section style="margin-bottom: 2rem;">
                <h3>Ethics & Privacy</h3>
                <p>
                    <strong>Anonymity First:</strong> We do not collect names of candidates or specific hiring managers. Our goal is to track <em>processes</em>, not individuals.
                </p>
                <p>
                    <strong>Data Integrity:</strong> Reports are vetted to prevent spam. We rely on the honesty of our community to build accurate statistical models.
                </p>
            </section>

            <section>
                <h3>Legal Disclaimer</h3>
                <p style="font-size: 0.9rem; opacity: 0.8;">
                    This website is for informational and research purposes only. The data presented is based on user-submitted reports and should be viewed as statistical indicators rather than definitive proof of misconduct in any specific case. We do not accuse any specific individual of illegal acts. We advocate for policy improvements and transparency.
                </p>
            </section>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Merit & Transparency Platform. Not for profit. For Justice.</p>
    </footer>

</body>
</html>
