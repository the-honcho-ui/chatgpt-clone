<?php
// backend/new_chat.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__ . '/db.php';

$title = "New Chat";
$stmt = $pdo->prepare("INSERT INTO chats (title, created_at) VALUES (:title, NOW())");
$stmt->execute(['title' => $title]);
$chat_id = $pdo->lastInsertId();

echo json_encode(['chat_id' => $chat_id, 'title' => $title]);
