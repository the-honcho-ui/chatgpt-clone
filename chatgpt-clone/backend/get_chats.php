<?php
// backend/get_chats.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("SELECT id, title, created_at FROM chats ORDER BY created_at DESC");
$chats = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($chats);
