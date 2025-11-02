<?php
// (API MỚI) Cung cấp dữ liệu cho student dashboard
session_start();
require_once "db_connect.php";
header('Content-Type: application/json');

// (FIX) Ưu tiên lấy user_id từ GET (để admin/gv xem)
// Nếu không có, mới lấy từ SESSION (tự xem)
$user_id_to_fetch = $_GET['user_id'] ?? ($_SESSION['user_id'] ?? 0);

if (!$user_id_to_fetch) {
    echo json_encode(['error' => 'Chưa đăng nhập hoặc không có ID người dùng']);
    exit;
}

try {
    // 1. Lấy thông tin cá nhân (dùng lại query của get_account_info)
    $stmt_info = $conn->prepare("
        SELECT u.fullname, c.class_name, g.group_name, s.id as student_id
        FROM users u
        LEFT JOIN students s ON u.id = s.user_id
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN group_members gm ON s.id = gm.student_id
        LEFT JOIN `groups` g ON gm.group_id = g.id
        WHERE u.id = ?
        LIMIT 1
    ");
    $stmt_info->bind_param("i", $user_id_to_fetch);
    $stmt_info->execute();
    $info = $stmt_info->get_result()->fetch_assoc();
    $stmt_info->close();

    if (!$info || !$info['student_id']) {
        echo json_encode(['error' => 'Không tìm thấy thông tin học sinh.']);
        exit;
    }

    // 2. Lấy lịch sử điểm (từ bảng scores)
    $stmt_scores = $conn->prepare("
        SELECT month, conduct_score 
        FROM scores 
        WHERE student_id = ? 
        ORDER BY id DESC
    ");
    $stmt_scores->bind_param("i", $info['student_id']);
    $stmt_scores->execute();
    $scores = $stmt_scores->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_scores->close();

    echo json_encode([
        'info' => $info,
        'scores' => $scores
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => 'Lỗi truy vấn Student: ' . $e->getMessage()]);
}
$conn->close();
?>
