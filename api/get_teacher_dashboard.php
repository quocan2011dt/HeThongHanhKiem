<?php
// (API MỚI) Cung cấp dữ liệu cho teacher dashboard
session_start();
require_once "db_connect.php";
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? 0;
// Cần check role teacher
// if ($_SESSION['role'] !== 'teacher') { ... }

$action = $_GET['action'] ?? 'get_classes';

try {
    if ($action === 'get_classes') {
        // Lấy các lớp mà giáo viên này chủ nhiệm
        $stmt = $conn->prepare("SELECT id, class_name FROM classes WHERE teacher_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $classes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['classes' => $classes]);
    } 
    
    elseif ($action === 'get_students' && isset($_GET['class_id'])) {
        $class_id = $_GET['class_id'];
        // Lấy học sinh của lớp này
        $stmt = $conn->prepare("
            SELECT u.id as user_id, s.id as student_id, u.fullname, sc.conduct_score, sc.month
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN (
                -- Lấy điểm tháng mới nhất
                SELECT s1.student_id, s1.conduct_score, s1.month
                FROM scores s1
                WHERE s1.id = (SELECT MAX(s2.id) FROM scores s2 WHERE s2.student_id = s1.student_id)
            ) sc ON s.id = sc.student_id
            WHERE s.class_id = ?
            ORDER BY u.fullname
        ");
        $stmt->bind_param("i", $class_id);
        $stmt->execute();
        $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['students' => $students]);
    }

} catch (Exception $e) {
    echo json_encode(['error' => 'Lỗi truy vấn Teacher: ' . $e->getMessage()]);
}
$conn->close();
?>
