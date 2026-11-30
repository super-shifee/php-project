<?php
// stats.php
require_once 'includes/db.php';

// Fetch Total Reports
$stmt = $pdo->query("SELECT COUNT(*) FROM reports");
$totalReports = $stmt->fetchColumn();

// Fetch Reports by Sector
$stmt = $pdo->query("SELECT sector, COUNT(*) as count FROM reports GROUP BY sector");
$sectorData = $stmt->fetchAll();

$sectors = [];
$sectorCounts = [];
foreach ($sectorData as $row) {
    $sectors[] = $row['sector'];
    $sectorCounts[] = $row['count'];
}

// Fetch Reports by Status
$stmt = $pdo->query("SELECT result_status, COUNT(*) as count FROM reports GROUP BY result_status");
$statusData = $stmt->fetchAll();

$statuses = [];
$statusCounts = [];
foreach ($statusData as $row) {
    $statuses[] = $row['result_status'];
    $statusCounts[] = $row['count'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics - Merit & Transparency Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="container" style="padding-top: 3rem; padding-bottom: 3rem;">
        
        <div class="glass-panel" style="text-align: center; margin-bottom: 3rem;">
            <h2>Transparency Dashboard</h2>
            <p>Real-time data from anonymous reports.</p>
            <div style="font-size: 3rem; font-weight: 800; color: #fff; margin-top: 1rem;">
                <?php echo $totalReports; ?>
            </div>
            <div style="font-size: 1rem; opacity: 0.8;">Total Reports Submitted</div>
        </div>

        <div class="features-grid" style="grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));">
            
            <div class="glass-panel">
                <h3 style="text-align: center; margin-bottom: 1.5rem;">Reports by Sector</h3>
                <div class="chart-container">
                    <canvas id="sectorChart"></canvas>
                </div>
            </div>

            <div class="glass-panel">
                <h3 style="text-align: center; margin-bottom: 1.5rem;">Outcome Distribution</h3>
                <div class="chart-container">
                    <canvas id="outcomeChart"></canvas>
                </div>
            </div>

        </div>

    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Merit & Transparency Platform. Not for profit. For Justice.</p>
    </footer>

    <script>
        // Pass PHP data to JavaScript
        const sectorLabels = <?php echo json_encode($sectors); ?>;
        const sectorCounts = <?php echo json_encode($sectorCounts); ?>;
        const statusLabels = <?php echo json_encode($statuses); ?>;
        const statusCounts = <?php echo json_encode($statusCounts); ?>;

        // Chart Global Defaults
        Chart.defaults.color = '#fff';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

        // Sector Chart (Bar)
        const ctxSector = document.getElementById('sectorChart').getContext('2d');
        new Chart(ctxSector, {
            type: 'bar',
            data: {
                labels: sectorLabels,
                datasets: [{
                    label: '# of Reports',
                    data: sectorCounts,
                    backgroundColor: 'rgba(255, 255, 255, 0.8)',
                    borderColor: 'rgba(255, 255, 255, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Outcome Chart (Doughnut)
        const ctxOutcome = document.getElementById('outcomeChart').getContext('2d');
        new Chart(ctxOutcome, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    label: '# of Reports',
                    data: statusCounts,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)', // Red
                        'rgba(54, 162, 235, 0.8)', // Blue
                        'rgba(255, 206, 86, 0.8)', // Yellow
                        'rgba(75, 192, 192, 0.8)', // Green
                        'rgba(153, 102, 255, 0.8)', // Purple
                    ],
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
