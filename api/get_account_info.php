<?php
// Đây là API CHUẨN để lấy thông tin người dùng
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
    // (FIX) Bổ sung JOIN để lấy tên TỔ
    $stmt = $conn->prepare("
        SELECT 
            u.fullname, u.username, u.email, u.role, 
            c.class_name, 
            s.student_code,
            g.group_name
        FROM users u
        LEFT JOIN students s ON u.id = s.user_id
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN group_members gm ON s.id = gm.student_id
        LEFT JOIN `groups` g ON gm.group_id = g.id
        WHERE u.id = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $user_id_to_fetch);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if (!$res) {
         echo json_encode(['error' => 'Không tìm thấy người dùng']);
         exit;
    }

    echo json_encode($res);
    $stmt->close();

} catch (Exception $e) {
    echo json_encode(['error' => 'Lỗi truy vấn: ' . $e->getMessage()]);
}
$conn->close();
?>
