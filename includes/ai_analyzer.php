<?php
// includes/ai_analyzer.php

require_once 'config.php';

function analyzeFairness($jobTitle, $org, $reqQual, $candQual, $examStatus, $outcome) {
    if (GEMINI_API_KEY === 'YOUR_API_KEY_HERE') {
        return [
            "error" => "API Key not configured. Please set your Google Gemini API Key in includes/config.php"
        ];
    }

    $prompt = "
    Act as an unbiased Expert HR Ethics & Recruitment Analyst.
    Analyze the following recruitment scenario for potential unfairness, nepotism, or irregularity.

    **Scenario Details:**
    - Job Title: $jobTitle
    - Organization: $org
    - Required Qualifications: $reqQual
    - Candidate's Qualifications: $candQual
    - Exam/Interview Result: " . ($examStatus ? "Passed" : "Failed/Unknown") . "
    - Final Outcome: $outcome

    **Task:**
    1. Evaluate if the rejection/hiring decision seems justified based on merit.
    2. Assign a 'Fairness Score' from 0 (Completely Unfair/Corrupt) to 10 (Completely Fair/Standard).
    3. Provide a brief analysis (maximum 3 sentences).
    4. Provide 1 actionable recommendation for the candidate.

    **Output Format (JSON Only):**
    {
        \"score\": number,
        \"analysis\": \"string\",
        \"recommendation\": \"string\"
    }
    ";

    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ],
        "generationConfig" => [
            "temperature" => 0.4,
            "responseMimeType" => "application/json"
        ]
    ];

    $ch = curl_init(GEMINI_API_URL . '?key=' . GEMINI_API_KEY);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        return ["error" => "Request Error: " . curl_error($ch)];
    }
    
    curl_close($ch);

    $jsonResponse = json_decode($response, true);

    if (isset($jsonResponse['candidates'][0]['content']['parts'][0]['text'])) {
        $rawText = $jsonResponse['candidates'][0]['content']['parts'][0]['text'];
        // Clean up markdown code blocks if present
        $rawText = str_replace(['```json', '```'], '', $rawText);
        return json_decode($rawText, true);
    } else {
        return ["error" => "Invalid response from AI provider.", "raw" => $jsonResponse];
    }
}
?>
