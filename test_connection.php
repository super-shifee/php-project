<?php
// debug_connection.php
require_once 'includes/db.php';
echo "<h2>System Check</h2>";
echo "<p>PHP is running correctly.</p>";
echo "<p>Current Directory: " . __DIR__ . "</p>";

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM candidates");
    $count = $stmt->fetchColumn();
    echo "<p style='color: green;'>Database Connected! Candidate Count: $count</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>Database Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Check Files:</h3>";
$files = ['index.php', 'register.php', 'login.php', 'includes/header.php'];
foreach ($files as $file) {
    echo "<p>$file: " . (file_exists($file) ? "<span style='color:green'>Found</span>" : "<span style='color:red'>MISSING</span>") . "</p>";
}
?>
