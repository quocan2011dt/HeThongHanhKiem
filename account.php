<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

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
  <title>Tài khoản - Hệ thống Quản lý Hạnh kiểm</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/account.css">
</head>

<body data-page="account">

    <div class="app-container">
        <div class="sidebar-overlay" id="sidebarOverlay"></div> 
        
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header"> </div>
			                <h2 class="sidebar-title">Tài khoản</h2>

            <nav class="sidebar-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="<?php echo $dashboard_link; ?>" class="nav-link active">
                            <span class="nav-text">Trở Lại Bản Điều Khiển</span>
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
      <h1>Thông tin cá nhân</h1>
      <p><strong>Họ tên:</strong> <span id="fullname">Đang tải...</span></p>
      <p><strong>Tên đăng nhập:</strong> <span id="username">Đang tải...</span></p>
      <p><strong>Email:</strong> <span id="email">Đang tải...</span></p>
      <p><strong>Vai trò:</strong> <span id="role">Đang tải...</span></p>
      <button onclick="changePassword()" class="btn" id="changePasswordBtn">Đổi mật khẩu</button>
    </div>
  </div>
        </main>
	</div>
	<script src="assets/js/main.js"></script>
	<script src="assets/js/account.js"></script>
</body>
</html>