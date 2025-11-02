<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) { http_response_code(403); echo json_encode(['error'=>'forbidden']); exit; }
$role = $_SESSION['role'];

if (!in_array($role, ['admin','teacher','class_monitor','group_leader'])) {
    http_response_code(403); echo json_encode(['error'=>'no_permission']); exit;
}

$title = trim($_POST['title'] ?? '');
$message = trim($_POST['message'] ?? '');
$target = trim($_POST['target'] ?? 'all'); // e.g., 'class_9A1' or 'all'

$stmt = $conn->prepare("INSERT INTO notifications (title, message, sender_id, target) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $title, $message, $_SESSION['user_id'], $target);
$stmt->execute();
echo json_encode(['ok'=>true]);
