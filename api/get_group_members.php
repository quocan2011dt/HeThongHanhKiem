<?php
session_start();
require_once "db_connect.php";
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) { 
    http_response_code(403); 
    echo json_encode(['error'=>'forbidden']); 
    exit; 
}

// Lấy thông tin group leader
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT g.id as group_id, g.group_name, c.class_name 
    FROM groups g 
    JOIN users u ON g.leader_id = u.id 
    JOIN classes c ON g.class_id = c.id 
    WHERE u.id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$group_info = $stmt->get_result()->fetch_assoc();

if (!$group_info) {
    echo json_encode([]);
    exit;
}

// Lấy thành viên trong tổ
$sql = "
    SELECT u.id, u.fullname, u.username, c.class_name, s.student_code,
           sc.conduct_score as score
    FROM group_members gm
    JOIN students s ON gm.student_id = s.id
    JOIN users u ON s.user_id = u.id
    JOIN classes c ON s.class_id = c.id
    LEFT JOIN scores sc ON s.id = sc.student_id
    WHERE gm.group_id = ?
    ORDER BY u.fullname
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $group_info['group_id']);
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while ($row = $result->fetch_assoc()) {
    $members[] = $row;
}

echo json_encode([
    'group_info' => $group_info,
    'members' => $members
]);
?>