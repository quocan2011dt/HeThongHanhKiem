<?php
require_once "api/db_connect.php";
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/register.css">
	<link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="register-page" data-page="register">
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1 class="register-title">Tạo tài khoản mới</h1>
                <p class="register-subtitle">Điền thông tin để tạo tài khoản</p>
            </div>
            
            <div class="error-message" id="errorMessage"></div>
            <div class="success-message" id="successMessage"></div>
            
            <form class="register-form" id="registerForm">
                <div class="form-group">
                    <label for="fullname" class="form-label">Họ và tên *</label>
                    <input type="text" id="fullname" name="fullname" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="username" class="form-label">Tên đăng nhập *</label>
                    <input type="text" id="username" name="username" class="form-input" required>
                    <div class="password-hint">Chỉ chứa chữ cái, số và dấu gạch dưới. Độ dài 3-20 ký tự.</div>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="example@email.com">
                    <div class="password-hint">Email để nhận thông báo (không bắt buộc)</div>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Mật khẩu *</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                    <div class="password-requirements">
                        <div class="requirement" id="lengthReq">
                            <span class="requirement-icon">✓</span>
                            <span>8-32 ký tự</span>
                        </div>
                        <div class="requirement" id="uppercaseReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 chữ hoa (A-Z)</span>
                        </div>
                        <div class="requirement" id="lowercaseReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 chữ thường (a-z)</span>
                        </div>
                        <div class="requirement" id="numberReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 số (0-9)</span>
                        </div>
                        <div class="requirement" id="specialReq">
                            <span class="requirement-icon">✓</span>
                            <span>Ít nhất 1 ký tự đặc biệt (!@#$%^&*)</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Xác nhận mật khẩu *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-register" id="registerBtn" disabled>Gửi yêu cầu</button>
                
                <div class="register-links">
                    <a href="login.php" class="link">Đã có tài khoản? Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
	<script src="assets/js/register.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d6ec217f96034',t:'MTc1OTUwNDkyMi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
