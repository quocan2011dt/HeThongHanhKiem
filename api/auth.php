<?php
session_start();
require_once __DIR__ . "/db_connect.php";
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

if ($action === 'login') {
    // Nhận dữ liệu JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
        exit;
    }
    
    $username = trim($input['username'] ?? '');
    $password = trim($input['password'] ?? '');

    // Kiểm tra đầu vào
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin']);
        exit;
    }

    try {
        // Tìm user trong database
        $stmt = $conn->prepare("SELECT id, username, password, role, fullname FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'Tên đăng nhập không tồn tại']);
            exit;
        }

        // So sánh mật khẩu plain text
        if ($password === $user['password']) {
            // Đăng nhập thành công - tạo session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['fullname'] = $user['fullname'];
            
            echo json_encode([
                'success' => true, 
                'message' => 'Đăng nhập thành công',
                'role' => $user['role'],
                'user_id' => $user['id']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Mật khẩu không đúng']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action không hợp lệ']);
?>