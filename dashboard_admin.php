<?php
require_once __DIR__ . '/includes/auth_check.php';
if ($_SESSION['role'] !== 'admin') {
    header("Location: no_permission.php");
    exit();
}
// (FIX) Xóa include("includes/config.php"); thừa
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
   <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/dashboard_admin.css">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<!-- (FIX) Thêm data-page để main.js biết cần chạy hàm gì -->
<body class="dashboard-page" data-page="dashboard-admin">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
		
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2 class="sidebar-title">Admin Panel</h2>
            </div>
            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="dashboard_admin.php" class="nav-link active">
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="account.php" class="nav-link">
                            <span class="nav-text">Quản lý tài khoản</span>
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
                        <a href="monthly_summary.php" class="nav-link">
                            <span class="nav-text">Báo cáo</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="notifications.php" class="nav-link">
                            <span class="nav-text">Thông báo</span>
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
                    <h1 class="page-title">Dashboard Admin</h1>
                </div>
            </header>

            
            <div class="dashboard-content">
                <div class="stats-section">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <span class="stat-value" id="totalStudents">--</span>
                            <span class="stat-label">Tổng học sinh</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value" id="activeStudents">--</span>
                            <span class="stat-label">Đang học</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value" id="averageScore">--</span>
                            <span class="stat-label">Điểm TB</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-value" id="totalClasses">--</span>
                            <span class="stat-label">Tổng lớp</span>
                        </div>
                    </div>
                </div>
                
                <div class="students-section">
                    <div class="section-header">
                        <h3 class="section-title">Danh sách học sinh</h3>
                    </div>
                    
                    <div class="table-container">
                        <table class="data-table">
                            <thead class="table-header">
                                <tr>
                                    <th>Họ tên</th>
                                    <th>Lớp</th>
                                    <th>Điểm</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <!-- (FIX) Xóa thẻ script lỗi trong tbody -->
                            <tbody id="studentsTableBody" class="table-body">
                                <!-- JS (từ main.js) sẽ điền vào đây -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- (FIX) XÓA TOÀN BỘ SCRIPT INLINE. Chỉ gọi file main.js -->
    <script src="assets/js/main.js"></script>
	<script src="assets/js/dashboard_admin.js"></script>
</body>
</html>
