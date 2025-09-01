<?php
// backend/update_chat_title.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__ . '/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['chat_id']) || empty($data['title'])) {
    echo json_encode(['error' => 'Invalid data']);
    exit;
}

$stmt = $pdo->prepare("UPDATE chats SET title = :title WHERE id = :id");
$stmt->execute(['title' => $data['title'], 'id' => $data['chat_id']]);

echo json_encode(['success' => true]);
