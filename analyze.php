<?php
// analyze.php
require_once 'includes/ai_analyzer.php';

$analysisResult = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_title = filter_input(INPUT_POST, 'job_title', FILTER_SANITIZE_STRING);
    $organization = filter_input(INPUT_POST, 'organization', FILTER_SANITIZE_STRING);
    $required_qualification = filter_input(INPUT_POST, 'required_qualification', FILTER_SANITIZE_STRING);
    $candidate_qualification = filter_input(INPUT_POST, 'candidate_qualification', FILTER_SANITIZE_STRING);
    $exam_passed = isset($_POST['exam_passed']) ? 1 : 0;
    $result_status = filter_input(INPUT_POST, 'result_status', FILTER_SANITIZE_STRING);

    if ($job_title) {
        $analysisResult = analyzeFairness($job_title, $organization, $required_qualification, $candidate_qualification, $exam_passed, $result_status);
        if (isset($analysisResult['error'])) {
            $error = $analysisResult['error'];
            $analysisResult = null;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Fairness Analyst - MeritTracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="container" style="padding-top: 3rem; padding-bottom: 3rem;">
        
        <div class="glass-panel" style="max-width: 800px; margin: 0 auto; margin-bottom: 2rem;">
            <h2 style="text-align: center;">🤖 AI Merit Analyst</h2>
            <p style="text-align: center; opacity: 0.8;">
                Not sure if your rejection was fair? Let our AI analyze the match between your skills and the job requirements.
            </p>
            
            <?php if (defined('GEMINI_API_KEY') && GEMINI_API_KEY === 'YOUR_API_KEY_HERE'): ?>
                <div style="background: rgba(255, 193, 7, 0.2); border: 1px solid #ffc107; padding: 1rem; border-radius: 8px; margin-top: 1rem; text-align: center;">
                    <strong>Setup Required:</strong> Please configure your Google Gemini API Key in <code>includes/config.php</code> to use this feature.
                </div>
            <?php endif; ?>
        </div>

        <div style="display: grid; grid-template-columns: 1fr <?php echo $analysisResult ? '1fr' : ''; ?>; gap: 2rem; max-width: 1000px; margin: 0 auto;">
            
            <!-- Input Form -->
            <div class="glass-panel">
                <h3 style="margin-bottom: 1.5rem;">Enter Case Details</h3>
                <form action="analyze.php" method="POST">
                    <div class="form-group">
                        <label>Job Title</label>
                        <input type="text" name="job_title" required value="<?php echo isset($_POST['job_title']) ? htmlspecialchars($_POST['job_title']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Organization</label>
                        <input type="text" name="organization" required value="<?php echo isset($_POST['organization']) ? htmlspecialchars($_POST['organization']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Required Qualifications</label>
                        <input type="text" name="required_qualification" required placeholder="e.g. Bachelor's Degree, 5 years exp" value="<?php echo isset($_POST['required_qualification']) ? htmlspecialchars($_POST['required_qualification']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Your Qualifications</label>
                        <input type="text" name="candidate_qualification" required placeholder="e.g. Master's Degree, 7 years exp" value="<?php echo isset($_POST['candidate_qualification']) ? htmlspecialchars($_POST['candidate_qualification']) : ''; ?>">
                    </div>
                    <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                        <input type="checkbox" id="exam_passed" name="exam_passed" style="width: auto;" <?php echo isset($_POST['exam_passed']) ? 'checked' : ''; ?>>
                        <label for="exam_passed" style="margin-bottom: 0;">I passed the exam/interview</label>
                    </div>
                     <div class="form-group">
                        <label>Outcome</label>
                        <select name="result_status" required>
                            <option value="Rejected">Rejected</option>
                            <option value="Pending">Pending</option>
                            <option value="Hired">Hired</option>
                            <option value="Unfairly Disqualified">Unfairly Disqualified</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Analyze Fairness</button>
                </form>
            </div>

            <!-- Results Column (Only shows if result exists) -->
            <?php if ($analysisResult): ?>
            <div class="glass-panel" style="border: 2px solid <?php echo $analysisResult['score'] >= 7 ? '#28a745' : ($analysisResult['score'] >= 4 ? '#ffc107' : '#dc3545'); ?>;">
                <h3 style="text-align: center; margin-bottom: 1rem;">Analysis Result</h3>
                
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="font-size: 4rem; font-weight: 800; color: <?php echo $analysisResult['score'] >= 7 ? '#28a745' : ($analysisResult['score'] >= 4 ? '#ffc107' : '#dc3545'); ?>;">
                        <?php echo $analysisResult['score']; ?>/10
                    </div>
                    <p style="opacity: 0.8;">Fairness Score</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <strong>🔍 Analysis:</strong>
                    <p><?php echo htmlspecialchars($analysisResult['analysis']); ?></p>
                </div>

                <div>
                    <strong>💡 Recommendation:</strong>
                    <p><?php echo htmlspecialchars($analysisResult['recommendation']); ?></p>
                </div>
                
                <div style="margin-top: 2rem; font-size: 0.8rem; opacity: 0.6; text-align: center;">
                    * AI analysis is based on provided details and is not legal advice.
                </div>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="glass-panel" style="border: 1px solid #dc3545;">
                    <h3 style="color: #dc3545;">Error</h3>
                    <p><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Merit & Transparency Platform. Not for profit. For Justice.</p>
    </footer>

</body>
</html>
