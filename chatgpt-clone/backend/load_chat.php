<?php
header('Content-Type: application/json');
require_once __DIR__ . '../config.php';
require_once __DIR__ . 'db.php';

$chat_id = isset($_GET['chat_id']) ? intval($_GET['chat_id']) : 0;
if ($chat_id === 0) {
    echo json_encode(['error' => 'No chat_id provided']);
    exit;
}

$stmt = $pdo->prepare("SELECT sender, content, created_at FROM messages WHERE chat_id = :chat_id ORDER BY created_at ASC");
$stmt->execute(['chat_id' => $chat_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($messages);
