<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');

$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['admin','teacher'])) { http_response_code(403); echo json_encode(['error'=>'forbidden']); exit; }

$q = "SELECT c.*, u.fullname AS student_name, s.class_id FROM complaints c JOIN students s ON c.student_id=s.id JOIN users u ON s.user_id=u.id ORDER BY c.created_at DESC";
$res = $conn->query($q);
$out=[];
while($r=$res->fetch_assoc()) $out[]=$r;
echo json_encode($out);
