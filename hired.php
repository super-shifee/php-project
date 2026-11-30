<?php
// hired.php
session_start();
require_once 'includes/db.php';
require_once 'includes/ai_analyzer.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
$ai_insight = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_title = filter_input(INPUT_POST, 'job_title', FILTER_SANITIZE_STRING);
    $organization = filter_input(INPUT_POST, 'organization', FILTER_SANITIZE_STRING);
    $sector = filter_input(INPUT_POST, 'sector', FILTER_SANITIZE_STRING);
    $required_qualification = filter_input(INPUT_POST, 'required_qualification', FILTER_SANITIZE_STRING);
    $my_qualification = filter_input(INPUT_POST, 'my_qualification', FILTER_SANITIZE_STRING);

    if ($job_title && $organization) {
        try {
            // Update User Status
            $stmt = $pdo->prepare("UPDATE candidates SET status = 'Hired', hired_job_title = ?, hired_organization = ?, hired_sector = ? WHERE id = ?");
            $stmt->execute([$job_title, $organization, $sector, $user_id]);

            // Optional: Insert into global reports too for stats?
            // For now, just update user profile.

            // Run AI Analysis
            $ai_result = analyzeFairness($job_title, $organization, $required_qualification, $my_qualification, 1, 'Hired');
            
            if (isset($ai_result['score'])) {
                $ai_insight = $ai_result;
            }

            $success = "Congratulations on your new job!";
            
        } catch (PDOException $e) {
            $error = "Error updating status: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I Got Hired - MeritTracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="container" style="padding-top: 5rem;">
        
        <div class="glass-panel" style="max-width: 600px; margin: 0 auto;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Update Employment Status</h2>
            
            <?php if ($success): ?>
                <div style="background: rgba(40, 167, 69, 0.2); border: 1px solid #28a745; color: #28a745; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <?php echo htmlspecialchars($success); ?> <a href="dashboard.php">Return to Dashboard</a>
                </div>

                <?php if ($ai_insight): ?>
                    <div style="background: rgba(255, 193, 7, 0.1); border: 1px solid #ffc107; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                        <h4 style="color: #ffc107; margin-bottom: 0.5rem;">🤖 AI Fairness Insight</h4>
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <span style="font-size: 2rem; font-weight: bold;"><?php echo $ai_insight['score']; ?>/10</span>
                            <span>Fairness Score</span>
                        </div>
                        <p><strong>Analysis:</strong> <?php echo htmlspecialchars($ai_insight['analysis']); ?></p>
                        <p style="margin-top: 0.5rem;"><strong>Tip:</strong> <?php echo htmlspecialchars($ai_insight['recommendation']); ?></p>
                    </div>
                <?php endif; ?>

            <?php else: ?>

                <?php if ($error): ?>
                    <div style="background: rgba(220, 53, 69, 0.2); border: 1px solid #dc3545; color: #ff6b6b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="hired.php" method="POST">
                    <div class="form-group">
                        <label>Job Title</label>
                        <input type="text" name="job_title" required placeholder="e.g. Software Engineer">
                    </div>
                    <div class="form-group">
                        <label>Organization Name</label>
                        <input type="text" name="organization" required placeholder="e.g. Tech Corp">
                    </div>
                    <div class="form-group">
                        <label>Sector</label>
                        <select name="sector" required>
                            <option value="Private">Private Sector</option>
                            <option value="Government">Government</option>
                            <option value="NGO">NGO</option>
                        </select>
                    </div>
                    
                    <h4 style="margin-top: 1.5rem; margin-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 0.5rem;">Qualifications</h4>
                    
                    <div class="form-group">
                        <label>Required Qualification for Job</label>
                        <input type="text" name="required_qualification" required placeholder="e.g. Bachelor's Degree">
                    </div>
                    <div class="form-group">
                        <label>My Qualification</label>
                        <input type="text" name="my_qualification" required placeholder="e.g. Master's Degree">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Confirm & Update Status</button>
                </form>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>
