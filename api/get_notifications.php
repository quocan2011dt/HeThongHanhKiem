<?php
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');
$res = $conn->query("SELECT n.*, u.fullname AS sender FROM notifications n LEFT JOIN users u ON n.sender_id=u.id ORDER BY n.created_at DESC");
$out=[]; while($r=$res->fetch_assoc()) $out[]=$r; echo json_encode($out);
