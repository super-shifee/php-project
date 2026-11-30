<?php
// includes/db.php

$host = 'localhost';
$dbname = 'merit_transparency';
$username = 'root'; // Default XAMPP/WAMP username, change as needed
$password = '';     // Default XAMPP/WAMP password, change as needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set PDO to throw exceptions on error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // In a production environment, you might log this error instead of showing it
    die("Database Connection Failed: " . $e->getMessage());
}
?>
