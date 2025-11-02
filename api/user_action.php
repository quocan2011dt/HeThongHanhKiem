<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { http_response_code(403); echo json_encode(['error'=>'forbidden']); exit; }

$action = $_POST['action'] ?? '';
$target = intval($_POST['user_id'] ?? 0);

if (!$action || !$target) { http_response_code(400); echo json_encode(['error'=>'missing']); exit; }

if ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i",$target); $stmt->execute(); echo json_encode(['ok'=>true]); exit;
}
if ($action === 'lock') {
    $stmt = $conn->prepare("ALTER TABLE users ADD COLUMN IF NOT EXISTS locked TINYINT(1) DEFAULT 0;"); // optional
    $stmt->execute();
    $stmt = $conn->prepare("UPDATE users SET locked=1 WHERE id=?"); $stmt->bind_param("i",$target); $stmt->execute(); echo json_encode(['ok'=>true]); exit;
}
if ($action === 'unlock') {
    $stmt = $conn->prepare("UPDATE users SET locked=0 WHERE id=?"); $stmt->bind_param("i",$target); $stmt->execute(); echo json_encode(['ok'=>true]); exit;
}
if ($action === 'change_role') {
    $newrole = $_POST['newrole'] ?? 'student';
    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si", $newrole, $target); $stmt->execute(); echo json_encode(['ok'=>true]); exit;
}
echo json_encode(['error'=>'unknown']);
