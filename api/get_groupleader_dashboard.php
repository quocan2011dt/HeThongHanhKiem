<?php
// (API MỚI) Cung cấp dữ liệu cho group leader dashboard
session_start();
require_once "db_connect.php";
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? 0;
// Cần check role group_leader
// if ($_SESSION['role'] !== 'group_leader') { ... }

try {
    // 1. Tìm tổ của tổ trưởng này
    $stmt_group = $conn->prepare("
        SELECT g.id as group_id, g.group_name, c.class_name 
        FROM `groups` g
        JOIN classes c ON g.class_id = c.id
        WHERE g.leader_id = ?
    ");
    $stmt_group->bind_param("i", $user_id);
    $stmt_group->execute();
    $group_info = $stmt_group->get_result()->fetch_assoc();
    $stmt_group->close();

    if (!$group_info) {
        echo json_encode(['error' => 'Bạn không phải là tổ trưởng của tổ nào.']);
        exit;
    }
    $group_id = $group_info['group_id'];

    // 2. Lấy tất cả thành viên trong tổ đó (từ bảng group_members)
    // (FIX) Database đã có dữ liệu mẫu nên query này sẽ chạy được
    $stmt_students = $conn->prepare("
        SELECT 
            u.id as user_id, s.id as student_id, u.fullname,
            sc.conduct_score, sc.month
        FROM group_members gm
        JOIN students s ON gm.student_id = s.id
        JOIN users u ON s.user_id = u.id
        LEFT JOIN (
            -- Lấy điểm tháng mới nhất
            SELECT s1.student_id, s1.conduct_score, s1.month
            FROM scores s1
            WHERE s1.id = (SELECT MAX(s2.id) FROM scores s2 WHERE s2.student_id = s1.student_id)
        ) sc ON s.id = sc.student_id
        WHERE gm.group_id = ?
        ORDER BY u.fullname
    ");
    $stmt_students->bind_param("i", $group_id);
    $stmt_students->execute();
    $students = $stmt_students->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_students->close();

    echo json_encode([
        'group_info' => $group_info,
        'students' => $students
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => 'Lỗi truy vấn Group Leader: ' . $e->getMessage()]);
}
$conn->close();
?>
