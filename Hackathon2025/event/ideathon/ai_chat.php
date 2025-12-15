<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load API Key from config
require_once('openai_config.php');

// Set response type
header('Content-Type: application/json');

// Get POSTed JSON data
$data = json_decode(file_get_contents('php://input'), true);
$userMessage = $data['message'] ?? '';

// Handle empty message
if (empty($userMessage)) {
    echo json_encode(['response' => 'No message received.']);
    exit;
}

// Prepare the request payload
$payload = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
        ['role' => 'user', 'content' => $userMessage],
    ],
];

// Call OpenAI API using cURL
$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OPENAI_API_KEY,
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);

// Handle cURL errors
if (curl_errno($ch)) {
    $errorMsg = curl_error($ch);
    curl_close($ch);
    echo json_encode(['response' => "cURL error: $errorMsg"]);
    exit;
}

curl_close($ch);

// Parse and validate response
$responseData = json_decode($response, true);

if (!isset($responseData['choices'][0]['message']['content'])) {
    echo json_encode(['response' => 'Unexpected API response.']);
    exit;
}

// Send reply to frontend
$botReply = $responseData['choices'][0]['message']['content'];
echo json_encode(['response' => $botReply]);

?>
