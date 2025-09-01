<?php
// backend/chat.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php'; // <-- New: DB connection

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['message'])) {
    echo json_encode(['error' => 'No message provided']);
    exit;
}

$message = trim($data['message']);
$chat_id = isset($data['chat_id']) ? intval($data['chat_id']) : 0;

// 1. Create new chat if no chat_id
if ($chat_id === 0) {
    $stmt = $pdo->prepare("INSERT INTO chats (title) VALUES (:title)");
    $stmt->execute(['title' => substr($message, 0, 50) ?: 'New Chat']);
    $chat_id = $pdo->lastInsertId();
}

// 2. Save user message
$stmt = $pdo->prepare("INSERT INTO messages (chat_id, sender, content) VALUES (:chat_id, 'user', :content)");
$stmt->execute(['chat_id' => $chat_id, 'content' => $message]);

// 3. Call Cohere API
$ch = curl_init('https://api.cohere.ai/v1/chat');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . COHERE_API_KEY,
    'Content-Type: application/json'
]);

$payload = json_encode([
    'model' => 'command-r-plus', // Best Cohere model
    'message' => $message
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(['error' => curl_error($ch)]);
    curl_close($ch);
    exit;
}
curl_close($ch);

// 4. Decode Cohere's response
$result = json_decode($response, true);
$ai_reply = $result['text'] ?? $result['reply'] ?? 'No response';

// 5. Save AI message
$stmt = $pdo->prepare("INSERT INTO messages (chat_id, sender, content) VALUES (:chat_id, 'assistant', :content)");
$stmt->execute(['chat_id' => $chat_id, 'content' => $ai_reply]);

// 6. Return same format + chat_id
echo json_encode([
    'chat_id' => $chat_id,
    'reply' => $ai_reply
]);
