<?php
// Bắt đầu session để kiểm tra nếu đã đăng nhập thì chuyển hướng
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
	<link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="login-page">

    <!-- (FIX 1) Xóa thẻ <form> bên ngoài. Chỉ giữ lại 1 thẻ form bên trong. -->
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Hệ thống Quản lý Điểm Hạnh kiểm</h1>
                <p class="login-subtitle">Đăng nhập để tiếp tục</p>
            </div>
            
            <div class="error-message" id="errorMessage" style="display:none;"></div>
            
            <!-- (FIX 2) Đây là form duy nhất, nó sẽ được xử lý bằng JavaScript -->
    <form class="login-form" id="loginForm" method="POST" action="api/login.php">
                <div class="form-group">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <input type="text" id="username" name="username" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-login" id="loginBtn">Đăng nhập</button>
                
                <div class="login-links">
                    <a href="reset_password.php" class="link">Quên mật khẩu?</a>
                    <a href="register.php" class="link">Tạo tài khoản mới</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- (FIX 3) VIẾT LẠI HOÀN TOÀN JAVASCRIPT -->
 <script src="assets/js/main.js"></script>
 <script src="assets/js/login.js"></script>
</body>
</html>
