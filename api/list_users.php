<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { http_response_code(403); echo json_encode([]); exit; }

$res = $conn->query("SELECT id, username, fullname, email, role, created_at, IFNULL(locked,0) as locked FROM users");
$out=[];
while($r=$res->fetch_assoc()) $out[]=$r;
echo json_encode($out);
