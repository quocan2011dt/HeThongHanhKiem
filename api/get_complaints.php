<?php
require_once "db_connect.php";
header('Content-Type: application/json; charset=utf-8');

$res = $conn->query("
    SELECT c.id, u.fullname AS student, c.content, c.status, c.created_at, c.image_path 
    FROM complaints c 
    JOIN students s ON c.student_id = s.id 
    JOIN users u ON s.user_id = u.id 
    ORDER BY c.created_at DESC
");
$out=[];
while($r=$res->fetch_assoc()) $out[] = $r;
echo json_encode($out);
?>