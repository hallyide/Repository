<?php
session_start();
require_once __DIR__ . '/../../app/repositories/MessageRepository.php';
require_once __DIR__ . '/../../app/repositories/UserRepository.php';
require_once __DIR__ . '/../../app/config/database.php';

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    exit;
}

$pdo = Flight::db();
$messageRepo = new MessageRepository($pdo);

$conversationId = $_GET['conversation_id'] ?? null;

header('Content-Type: application/json');

if (!$conversationId) {
    echo json_encode([]);
    exit;
}

echo json_encode(
    $messageRepo->getConversationMessages($conversationId)
);
