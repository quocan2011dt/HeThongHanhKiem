<?php
require_once "db_connect.php";

$fullname = $_POST['fullname'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$fullname || !$username || !$password) {
    echo "Thiếu thông tin";
    exit;
}

$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s",$username);
$stmt->execute();
if ($stmt->get_result()->num_rows>0) {
    echo "Tên đăng nhập đã tồn tại";
    exit;
}

// Lưu mật khẩu dạng plain text
$stmt = $conn->prepare("INSERT INTO users (username, password, fullname, email, role) VALUES (?, ?, ?, ?, 'student')");
$stmt->bind_param("ssss", $username, $password, $fullname, $email);
$res = $stmt->execute();
if ($res) {
    echo "Yêu cầu đã gửi. Chờ admin duyệt.";
} else {
    echo "Lỗi: " . $conn->error;
}
?>