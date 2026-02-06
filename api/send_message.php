<?php
session_start();
require_once __DIR__ . '/../../app/repositories/MessageRepository.php';
require_once __DIR__ . '/../../app/config/database.php';

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$conversationId = $data['conversation_id'] ?? null;
$message = trim($data['message'] ?? '');

if (!$conversationId || $message === '') {
    http_response_code(400);
    exit;
}

$pdo = Flight::db();
$messageRepo = new MessageRepository($pdo);

$messageRepo->sendMessage(
    $conversationId,
    $_SESSION['user']['id'],
    $message
);

echo json_encode(['success' => true]);
