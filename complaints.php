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
  <title>Khiếu nại</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/complaints.css">
</head>
<body data-page="complaints">
    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div> 
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header"> </div>
				<h2 class="sidebar-title">Khiếu nại</h2>

            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="<?php echo $dashboard_link; ?>" class="nav-link active">
                            <span class="nav-text">Trở Lại Bản Điều Khiển</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="account.php" class="nav-link">
                            <span class="nav-text">Tài khoản</span>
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
                </div>
            </header>
 
  <div class="main">
    <div class="card">
      <h1>Gửi khiếu nại</h1>
      <form id="complaintForm" enctype="multipart/form-data">
        <label for="period">Tuần/Tháng</label>
        <input type="text" id="period" name="period" placeholder="Ví dụ: Tuần 3">
        <label for="content">Nội dung khiếu nại</label>
        <textarea id="content" name="content" rows="4"></textarea>
        <label for="image">Ảnh minh chứng</label>
        <input type="file" id="image" name="image">
        <button type="submit">Gửi khiếu nại</button>
      </form>
    </div>
    <div class="card">
      <h1>Khiếu nại đã gửi</h1>
      <table>
        <thead><tr><th>Thời gian</th><th>Nội dung</th><th>Trạng thái</th></tr></thead>
        <tbody id="complaintsTable">
          <tr><td colspan="3">Đang tải...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
<script src="assets/js/main.js"></script>
<script src="assets/js/complaints.js"></script>
</body>
</html>