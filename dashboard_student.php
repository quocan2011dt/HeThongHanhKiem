<?php
require_once "api/db_connect.php";
require_once __DIR__ . '/includes/auth_check.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: no_permission.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Học sinh - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="assets/css/main.css">
   <link rel="stylesheet" href="assets/css/dashboard_student.css">
</head>
<body class="dashboard-page" data-page="dashboard-student">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div> 
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Học sinh</h2>
            </div>
            
            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="dashboard_student.php" class="nav-link active">
                            <span class="nav-text">Xem điểm</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="complaints.php" class="nav-link">
                            <span class="nav-text">Khiếu nại</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="notifications.php" class="nav-link">
                            <span class="nav-text">Thông báo</span>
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
                    <h1 class="page-title">Xem điểm cá nhân</h1>
                </div>
            </header>
            
            <div class="dashboard-content">
                <!-- Student Info -->
                <div class="student-info">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Họ tên</span>
                            <span class="info-value" id="studentName">--</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Lớp</span>
                            <span class="info-value" id="studentClass">--</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tổ</span>
                            <span class="info-value" id="studentGroup">--</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Xếp hạng lớp</span>
                            <span class="info-value" id="classRank">--</span>
                        </div>
                    </div>
                </div>


                <!-- Score Cards -->
                <div class="scores-grid">
				
                    <div class="score-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <span class="card-icon">📅</span>
                                Điểm tuần
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="score-display">
                                <span class="score-number" id="weeklyScore">--</span>
                                <span class="score-label">Điểm tuần hiện tại</span>
                            </div>
                            <div class="score-details">
                                <div class="detail-item">
                                    <span class="detail-label">Tuần:</span>
                                    <span class="detail-value" id="currentWeek">--</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Trung bình tuần:</span>
                                    <span class="detail-value" id="weeklyAverage">--</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Score -->
                    <div class="score-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <span class="card-icon">📊</span>
                                Điểm tháng
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="score-display">
                                <span class="score-number" id="monthlyScore">--</span>
                                <span class="score-label">Điểm tháng hiện tại</span>
                            </div>
                            <div class="score-details">
                                <div class="detail-item">
                                    <span class="detail-label">Tháng:</span>
                                    <span class="detail-value" id="currentMonth">--</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Trung bình tháng:</span>
                                    <span class="detail-value" id="monthlyAverage">--</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cumulative Score -->
                    <div class="score-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <span class="card-icon">🏆</span>
                                Điểm tích lũy
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="score-display">
                                <span class="score-number" id="cumulativeScore">--</span>
                                <span class="score-label">Tổng điểm tích lũy</span>
                            </div>
                            <div class="score-details">
                                <div class="detail-item">
                                    <span class="detail-label">Từ đầu năm:</span>
                                    <span class="detail-value" id="yearToDate">--</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Trung bình chung:</span>
                                    <span class="detail-value" id="overallAverage">--</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AI Feedback -->
                <div class="ai-feedback">
                    <div class="feedback-header">
                        <h2 class="feedback-title">
                            <span class="card-icon">🤖</span>
                            Nhận xét AI
                        </h2>
                    </div>
                    <div class="feedback-body">
                        <div class="feedback-content" id="aiFeedbackContent">
                            <div class="feedback-empty">
                                <div class="empty-state-icon">🤖</div>
                                <p class="empty-state-text">Chưa có nhận xét từ AI</p>
                            </div>
                        </div>
                        <div class="feedback-tags" id="feedbackTags" style="display: none;">
                            <!-- AI feedback tags will be inserted here -->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
	<script src="assets/js/main.js"></script>
	<script src="assets/js/dashboard_student.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d8a88a3286034',t:'MTc1OTUwNjA2My4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
