<?php
// submit.php
require_once 'includes/db.php';

$message = '';
$messageType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $reporter_name = filter_input(INPUT_POST, 'reporter_name', FILTER_SANITIZE_STRING);
    $reporter_email = filter_input(INPUT_POST, 'reporter_email', FILTER_SANITIZE_EMAIL);
    $job_title = filter_input(INPUT_POST, 'job_title', FILTER_SANITIZE_STRING);
    $organization = filter_input(INPUT_POST, 'organization', FILTER_SANITIZE_STRING);
    $required_qualification = filter_input(INPUT_POST, 'required_qualification', FILTER_SANITIZE_STRING);
    $candidate_qualification = filter_input(INPUT_POST, 'candidate_qualification', FILTER_SANITIZE_STRING);
    $exam_passed = isset($_POST['exam_passed']) ? 1 : 0;
    $result_status = filter_input(INPUT_POST, 'result_status', FILTER_SANITIZE_STRING);
    $sector = filter_input(INPUT_POST, 'sector', FILTER_SANITIZE_STRING);

    if ($reporter_name && $reporter_email && $job_title && $organization && $required_qualification && $candidate_qualification && $result_status && $sector) {
        $sql = "INSERT INTO reports (reporter_name, reporter_email, job_title, organization, required_qualification, candidate_qualification, exam_passed, result_status, sector) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$reporter_name, $reporter_email, $job_title, $organization, $required_qualification, $candidate_qualification, $exam_passed, $result_status, $sector]);
            $message = "Report submitted successfully. Thank you for contributing to transparency & merit.";
            $messageType = "success";
        } catch (PDOException $e) {
            $message = "Error submitting report: " . $e->getMessage();
            $messageType = "error";
        }
    } else {
        $message = "Please fill in all required fields.";
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report - Merit & Transparency Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="container" style="padding-top: 3rem; padding-bottom: 3rem;">
        <div class="glass-panel" style="max-width: 600px; margin: 0 auto;">
            <h2 style="text-align: center;">Submit Anonymous Report</h2>
            <p style="text-align: center; font-size: 0.9rem; opacity: 0.8; margin-bottom: 2rem;">
                Help us track unfair hiring practices. Your identity is never recorded.
            </p>

            <?php if ($message): ?>
                <div style="padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; <?php echo $messageType == 'success' ? 'background: rgba(40, 167, 69, 0.2); border: 1px solid #28a745;' : 'background: rgba(220, 53, 69, 0.2); border: 1px solid #dc3545;'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form action="submit.php" method="POST">

                <div class="form-group">
                    <label for="reporter_name">Your Name * (Kept Confidential)</label>
                    <input type="text" id="reporter_name" name="reporter_name" required placeholder="e.g. John Doe">
                </div>

                <div class="form-group">
                    <label for="reporter_email">Your Email * (For Admin Verification)</label>
                    <input type="email" id="reporter_email" name="reporter_email" required placeholder="name@example.com">
                </div>
                
                <div class="form-group">
                    <label for="job_title">Job Title / Position *</label>
                    <input type="text" id="job_title" name="job_title" required placeholder="e.g. Senior Accountant">
                </div>

                <div class="form-group">
                    <label for="organization">Organization / Department *</label>
                    <input type="text" id="organization" name="organization" required placeholder="e.g. Ministry of Finance">
                </div>

                <div class="form-group">
                    <label for="sector">Sector *</label>
                    <select id="sector" name="sector" required>
                        <option value="" disabled selected>Select Sector</option>
                        <option value="Government">Government / Public</option>
                        <option value="Private">Private Company</option>
                        <option value="NGO">NGO / Non-Profit</option>
                        <option value="Education">Education / University</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="required_qualification">Required Qualification *</label>
                    <input type="text" id="required_qualification" name="required_qualification" required placeholder="e.g. Bachelor's Degree in Accounting">
                </div>

                <div class="form-group">
                    <label for="candidate_qualification">My Qualification *</label>
                    <input type="text" id="candidate_qualification" name="candidate_qualification" required placeholder="e.g. Master's + CPA">
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                    <input type="checkbox" id="exam_passed" name="exam_passed" style="width: auto;">
                    <label for="exam_passed" style="margin-bottom: 0;">I passed the written exam / interview</label>
                </div>

                <div class="form-group">
                    <label for="result_status">Final Outcome *</label>
                    <select id="result_status" name="result_status" required>
                        <option value="" disabled selected>Select Outcome</option>
                        <option value="Rejected">Rejected ( despite qualifications )</option>
                        <option value="Pending">Pending / No Response</option>
                        <option value="Hired">Hired (Reporting Success)</option>
                        <option value="Unfairly Disqualified">Unfairly Disqualified</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Submit Report</button>

            </form>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Merit & Transparency Platform. Not for profit. For Justice.</p>
    </footer>

</body>
</html>
