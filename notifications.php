<?php
require_once "includes/auth_check.php";
require_once "api/db_connect.php";
$role = $_SESSION['role'];
$dashboard_link = match ($role) {
    'admin' => 'dashboard_admin.php',
    'teacher' => 'dashboard_teacher.php',
    'class_monitor' => 'dashboard_classmonitor.php',
    'group_leader' => 'dashboard_groupleader.php',
    default => 'dashboard_student.php'
};
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thông báo</title>
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/notifications.css">
</head>
<body data-page="notifications">
      <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div> 
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header"> </div>
			                <h2 class="sidebar-title">Thông Báo</h2>

            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="<?php echo $dashboard_link; ?>" class="nav-link active">
                            <span class="nav-text">Trở Lại Bản Điều Khiển</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="complaints.php" class="nav-link">
                            <span class="nav-text">Tài khoản</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="notifications.php" class="nav-link">
                            <span class="nav-text">Khiếu nại</span>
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
                </div>
            </header>
 
  <div class="main">
    <div class="card">
      <h1>Danh sách thông báo</h1>
      <table>
        <thead><tr><th>Tiêu đề</th><th>Nội dung</th><th>Ngày</th></tr></thead>
        <tbody id="notificationsTable"><!-- SQL load --></tbody>
      </table>
    </div>
  </div>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/notifications.js"></script>
</body>
</html>
