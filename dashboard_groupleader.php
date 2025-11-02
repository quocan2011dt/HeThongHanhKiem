<?php
require_once "api/db_connect.php";
require_once __DIR__ . '/includes/auth_check.php';

if ($_SESSION['role'] !== 'group_leader') {
    header('Location: no_permission.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tổ trưởng - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/dashboard_groupleader.css">
</head>
<body class="dashboard-page" data-page="dashboard-groupleader">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Tổ trưởng</h2>
            </div>

            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="dashboard_groupleader.php" class="nav-link active">
                            <span class="nav-text">Quản lý điểm tổ</span>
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
                        <a href="complaints.php" class="nav-link">
                            <span class="nav-text">Khiếu nại</span>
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
                    <h1 class="page-title">Quản lý điểm tổ</h1>
                </div>
                <div class="user-info">
                    <span class="user-name">Tổ trưởng</span>
                </div>
            </header>
            
            <div class="dashboard-content">
                <div class="week-selector">
                    <label for="weekSelect" class="selector-label">Chọn tuần:</label>
                    <select id="weekSelect" class="week-select">
                        <option value="">-- Chọn tuần --</option>
                        <option value="week1">Tuần 1 (01/01 - 07/01)</option>
                        <option value="week2">Tuần 2 (08/01 - 14/01)</option>
                        <option value="week3">Tuần 3 (15/01 - 21/01)</option>
                        <option value="week4">Tuần 4 (22/01 - 28/01)</option>
                    </select>
                    <div class="group-info">
                        <span>Tổ: <strong>Tổ 1</strong> | Lớp: <strong>10A1</strong></span>
                    </div>
                </div>
                
                <div class="members-section">
                    <div class="section-header">
                        <h3 class="section-title">Danh sách tổ viên</h3>
                        <button class="btn btn-primary" onclick="saveAllScores()">Lưu tất cả</button>
                    </div>
                    
                    <div class="table-container">
                        <table class="data-table">
                            <thead class="table-header">
                                <tr>
                                    <th>Họ tên</th>
                                    <th>Lớp</th>
                                    <th>Điểm tuần</th>
                                    <th>Ghi chú</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="membersTableBody" class="table-body">
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">👥</div>
                                            <p class="empty-state-text">Vui lòng chọn tuần để xem danh sách tổ viên</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
<script src="assets/js/main.js"></script>
<script src="assets/js/dashboard_groupleader.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d8703669d6034',t:'MTc1OTUwNTkxNS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
