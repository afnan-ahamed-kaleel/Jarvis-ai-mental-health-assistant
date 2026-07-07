<?php
session_start();
// Security Check: Only logged-in users can access the AI endpoint
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

// Accept inbound JSON payloads from our javascript frontend
$inputData = json_decode(file_get_contents('php://input'), true);
$userText = isset($inputData['message']) ? trim($inputData['message']) : '';

if (empty($userText)) {
    echo json_encode(['error' => 'Message cannot be empty']);
    exit();
}

// 1. PLACE YOUR SECURE KEY HERE (Hidden safely on the server side)
$apiKey = "AQ.Ab8RN6JEJAXPwncaFy97KJCiusN8AxZN0UEGaCS--Cxr-7m7ww"; 
$apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . $apiKey;

// 2. Structuring the payload matching Gemini's formal context system
$systemPrompt = "Context: You are Jarvis, a supportive AI mental health assistant. Be empathetic, use helpful emojis, and keep replies under 3 sentences.";

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $systemPrompt . "\nUser input: " . $userText]
            ]
        ]
    ]
];

// 3. Dispatching Payload to Google Gateway via cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

// Execute request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode(['error' => 'Gateway transport execution failure']);
    curl_close($ch);
    exit();
}
curl_close($ch);

// Forward the raw JSON response back to our frontend script
header('Content-Type: application/json');
echo $response;
?>