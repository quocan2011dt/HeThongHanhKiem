<?php
require_once "db_connect.php";

// Lấy tổng số học sinh
$total_students = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'")->fetch_assoc()['total'];

// Lấy số học sinh đang học
$active_students = $conn->query("SELECT COUNT(*) as active FROM students WHERE status = 'active'")->fetch_assoc()['active'];

// Lấy điểm trung bình (lấy điểm mới nhất của mỗi học sinh và tính trung bình)
$average_score_result = $conn->query("
    SELECT AVG(conduct_score) as average 
    FROM scores 
    WHERE id IN (SELECT MAX(id) FROM scores GROUP BY student_id)
");
$average_score = $average_score_result->fetch_assoc()['average'];
if (!$average_score) $average_score = 0;

// Lấy tổng số lớp
$total_classes = $conn->query("SELECT COUNT(*) as total FROM classes")->fetch_assoc()['total'];

echo json_encode([
    'total_students' => $total_students,
    'active_students' => $active_students,
    'average_score' => round($average_score, 1),
    'total_classes' => $total_classes
]);
?>