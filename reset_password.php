<?php
require_once "api/db_connect.php";
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/reset_password.css">
</head>
<body class="reset-page" data-page="reset-password">
    <div class="reset-container">
        <div class="reset-card">
            <div class="reset-header">
                <h1 class="reset-title">Đặt lại mật khẩu</h1>
                <p class="reset-subtitle">Nhập thông tin để yêu cầu đổi mật khẩu</p>
            </div>
            
            <div class="error-message" id="errorMessage"></div>
            <div class="success-message" id="successMessage"></div>
            
            <form class="reset-form" id="resetForm">
                <div class="form-group">
                    <label for="username_email" class="form-label">Tên đăng nhập hoặc Email</label>
                    <input type="text" id="username_email" name="username_email" class="form-input" 
                           placeholder="Nhập tên đăng nhập hoặc email của bạn" required>
                </div>
                
                <div class="notice">
                    <p class="notice-text">
                        <span class="info-icon">i</span>
                        Yêu cầu sẽ được gửi đến admin xét duyệt. Bạn sẽ nhận được thông báo khi yêu cầu được xử lý.
                    </p>
                </div>
                
                <button type="submit" class="btn btn-primary btn-reset" id="resetBtn">Gửi yêu cầu</button>
                
                <div class="reset-links">
                    <a href="login.php" class="link">← Quay lại đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
    <script src="assets/js/main.js"></script>
	<script src="assets/js/reset_password.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d70ff30266034',t:'MTc1OTUwNTAxMy4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
