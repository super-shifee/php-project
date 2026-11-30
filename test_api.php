<?php
// test_api.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Diagnostic Tool for Meridian Platform AI\n";
echo "----------------------------------------\n";

if (!file_exists('includes/config.php')) {
    die("❌ Error: includes/config.php not found.\n");
}

require_once 'includes/config.php';

echo "✅ Configuration file found.\n";

if (!defined('GEMINI_API_KEY')) {
    die("❌ Error: GEMINI_API_KEY constant not defined.\n");
}

if (GEMINI_API_KEY === 'YOUR_API_KEY_HERE') {
    echo "⚠️  Warning: API Key is still set to the default placeholder.\n";
    echo "   Please edit includes/config.php and paste your actual key.\n";
} elseif (empty(GEMINI_API_KEY)) {
    echo "❌ Error: API Key is empty.\n";
} else {
    echo "✅ API Key is configured (Length: " . strlen(GEMINI_API_KEY) . " chars).\n";
    echo "   Key starts with: " . substr(GEMINI_API_KEY, 0, 4) . "...\n";
}

echo "\nTesting Connection to Google Gemini API...\n";

$data = [
    "contents" => [
        ["parts" => [["text" => "Say 'Hello World' if you can hear me."]]]
    ]
];

$ch = curl_init(GEMINI_API_URL . '?key=' . GEMINI_API_KEY);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
// Disable SSL verification for local testing if needed (use with caution in prod)
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "❌ cURL Error: " . curl_error($ch) . "\n";
} else {
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo "✅ HTTP Status Code: $httpCode\n";
    
    $json = json_decode($response, true);
    if (isset($json['error'])) {
        echo "❌ API Error Response:\n";
        print_r($json['error']);
    } elseif (isset($json['candidates'])) {
        echo "✅ success! AI Response:\n";
        echo $json['candidates'][0]['content']['parts'][0]['text'] . "\n";
    } else {
        echo "❓ Unexpected Response:\n";
        echo $response . "\n";
    }
}
curl_close($ch);
?>
