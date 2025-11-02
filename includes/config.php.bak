<?php
// 🧩 Cấu hình thông tin cơ sở dữ liệu
$servername = "localhost";   // máy chủ (thường là localhost nếu dùng XAMPP)
$username   = "root";        // tài khoản MySQL (mặc định root)
$password   = "";            // mật khẩu (nếu có thì nhập vào đây)
$dbname     = "student_system"; // tên cơ sở dữ liệu bạn tạo trong phpMyAdmin

// 🔌 Kết nối tới MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// ⚠️ Kiểm tra lỗi kết nối
if ($conn->connect_error) {
    die("Kết nối cơ sở dữ liệu thất bại: " . $conn->connect_error);
}

// ✅ Nếu thành công
// echo "Kết nối thành công!";
?>
