<?php
require_once "api/db_connect.php";

require_once __DIR__ . '/includes/auth_check.php';

if ($_SESSION['role'] !== 'class_monitor') {
    header('Location: no_permission.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Lớp trưởng - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/dashboard_classmonitor.css">
<link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="dashboard-page" data-page="dashboard-classmonitor">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Lớp trưởng</h2>
            </div>
            
            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="dashboard_classmonitor.php" class="nav-link active">
                            <span class="nav-text">Quản lý điểm lớp</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="complaints.php" class="nav-link">
                            <span class="nav-text">Khiếu nại</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="account.php" class="nav-link">
                            <span class="nav-text">Báo cáo</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="notifications.php" class="nav-link">
                            <span class="nav-text">Thông báo</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="points_manage.php" class="nav-link">
                            <span class="nav-text">Quản lý điểm</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="account.php" class="nav-link">
                            <span class="nav-text">Tài khoản</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="login.php" class="logout-btn">Đăng xuất</a>
            </div>
        </aside>
        
        <main class="main-content" id="mainContent">
            <header class="main-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">☰</button>
                    <h1 class="page-title">Dashboard Lớp trưởng</h1>
                </div>
                <div class="user-info">
                    <span class="user-name">Lớp trưởng</span>
                </div>
            </header>
            
            <div class="dashboard-content">
                <div class="tab-navigation">
                    <button class="tab-button active" data-tab="class-management">Quản lý lớp</button>
                    <button class="tab-button" data-tab="personal-scores">Xem điểm cá nhân</button>
                </div>
                
                <div class="tab-content">
                    <!-- Class Management Tab -->
                    <div class="tab-pane active" id="class-management">
                        <div class="section-header">
                            <h3 class="section-title">Danh sách học sinh lớp</h3>
                        </div>
                        
                        <div class="table-container">
                            <table class="data-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Họ tên</th>
                                        <th>Lớp</th>
                                        <th>Điểm hiện tại</th>
                                        <th>Nhập/Sửa điểm</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="classStudentsTableBody" class="table-body">
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <div class="empty-state-icon">👥</div>
                                                <p class="empty-state-text">Không có dữ liệu học sinh</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Personal Scores Tab -->
                    <div class="tab-pane" id="personal-scores">
                        <div class="personal-info">
                            <div class="info-grid">
                                <div class="info-card">
                                    <span class="info-label">Họ tên</span>
                                    <span class="info-value" id="personalName">--</span>
                                </div>
                                <div class="info-card">
                                    <span class="info-label">Lớp</span>
                                    <span class="info-value" id="personalClass">--</span>
                                </div>
                                <div class="info-card">
                                    <span class="info-label">Điểm hiện tại</span>
                                    <span class="info-value" id="personalScore">--</span>
                                </div>
                                <div class="info-card">
                                    <span class="info-label">Xếp hạng</span>
                                    <span class="info-value" id="personalRank">--</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="section-header">
                            <h3 class="section-title">Lịch sử điểm</h3>
                        </div>
                        
                        <div class="table-container">
                            <table class="data-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Ngày</th>
                                        <th>Loại điểm</th>
                                        <th>Điểm</th>
                                        <th>Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody id="personalScoresTableBody" class="table-body">
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <div class="empty-state-icon">📊</div>
                                                <p class="empty-state-text">Không có lịch sử điểm</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
	<script src="assets/js/main.js"></script>
<script src="assets/js/dashboard_classmonitor.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d832396066034',t:'MTc1OTUwNTc1Ny4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
