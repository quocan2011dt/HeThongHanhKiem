<?php
// (API MỚI) Cung cấp dữ liệu cho class monitor dashboard
session_start();
require_once "db_connect.php";
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? 0;
// Cần check role class_monitor
// if ($_SESSION['role'] !== 'class_monitor') { ... }

try {
    // 1. Tìm lớp của lớp trưởng này
    $stmt_class = $conn->prepare("SELECT id as class_id FROM classes WHERE class_monitor_id = ?");
    $stmt_class->bind_param("i", $user_id);
    $stmt_class->execute();
    $class_info = $stmt_class->get_result()->fetch_assoc();
    $stmt_class->close();

    if (!$class_info) {
        echo json_encode(['error' => 'Bạn không phải là lớp trưởng của lớp nào.']);
        exit;
    }
    $class_id = $class_info['class_id'];

    // 2. Lấy tất cả học sinh trong lớp đó
    $stmt_students = $conn->prepare("
        SELECT 
            u.id as user_id, u.fullname, 
            g.group_name,
            sc.conduct_score, sc.month
        FROM students s
        JOIN users u ON s.user_id = u.id
        LEFT JOIN group_members gm ON s.id = gm.student_id
        LEFT JOIN `groups` g ON gm.group_id = g.id
        LEFT JOIN (
            -- Lấy điểm tháng mới nhất
            SELECT s1.student_id, s1.conduct_score, s1.month
            FROM scores s1
            WHERE s1.id = (SELECT MAX(s2.id) FROM scores s2 WHERE s2.student_id = s1.student_id)
        ) sc ON s.id = sc.student_id
        WHERE s.class_id = ?
        ORDER BY g.group_name, u.fullname
    ");
    $stmt_students->bind_param("i", $class_id);
    $stmt_students->execute();
    $students = $stmt_students->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_students->close();

    echo json_encode(['students' => $students]);

} catch (Exception $e) {
    echo json_encode(['error' => 'Lỗi truy vấn Class Monitor: ' . $e->getMessage()]);
}
$conn->close();
?>
