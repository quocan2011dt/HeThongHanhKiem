<?php
require_once "includes/auth_check.php";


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
    <title>Quản lý Điểm - Hệ thống Quản lý Điểm Hạnh kiểm</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/points_manage.css">
<link rel="stylesheet" href="assets/css/main.css">
</head>
<body data-page="point-manage">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <nav class="breadcrumb">
	<a href="<?php echo $dashboard_link; ?>">Dashboard</a>
                <span class="breadcrumb-separator">•</span>
                <span>Quản lý Điểm</span>
            </nav>
            <h1 class="page-title">Quản lý Điểm</h1>
            <p class="page-subtitle">Thêm, sửa, xóa điểm hạnh kiểm của học sinh</p>
        </div>

        <!-- Controls -->
        <div class="controls-section">
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Tìm kiếm theo tên, lớp..." id="searchInput">
                <button class="btn btn-secondary" onclick="searchPoints()">Tìm kiếm</button>
            </div>
            <button class="btn btn-primary" onclick="openAddModal()">+ Thêm điểm</button>
        </div>

        <!-- Points Table -->
        <div class="table-section">
            <div class="table-header">
                <h3 class="table-title">Danh sách điểm</h3>
            </div>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Họ tên</th>
                            <th>Lớp/Tổ</th>
                            <th>Tuần</th>
                            <th>Điểm</th>
                            <th>Ghi chú</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="pointsTableBody">
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📊</div>
                                    <p class="empty-state-text">Không có dữ liệu điểm</p>
                                    <p class="empty-state-subtext">Nhấn "Thêm điểm" để bắt đầu</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal" id="pointModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Thêm điểm mới</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="pointForm">
                    <div class="form-group">
                        <label class="form-label" for="studentName">Họ tên học sinh *</label>
                        <input type="text" class="form-control" id="studentName" required>
                        <div class="error-message" id="studentNameError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="classGroup">Lớp/Tổ *</label>
                        <input type="text" class="form-control" id="classGroup" placeholder="VD: 10A1/Tổ 1" required>
                        <div class="error-message" id="classGroupError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="week">Tuần *</label>
                        <select class="form-control" id="week" required>
                            <option value="">-- Chọn tuần --</option>
                            <option value="week1">Tuần 1 (01/01 - 07/01)</option>
                            <option value="week2">Tuần 2 (08/01 - 14/01)</option>
                            <option value="week3">Tuần 3 (15/01 - 21/01)</option>
                            <option value="week4">Tuần 4 (22/01 - 28/01)</option>
                        </select>
                        <div class="error-message" id="weekError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="score">Điểm *</label>
                        <input type="number" class="form-control" id="score" min="0" max="10" step="0.1" placeholder="0-10" required>
                        <div class="error-message" id="scoreError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="notes">Ghi chú</label>
                        <textarea class="form-control" id="notes" rows="3" placeholder="Ghi chú về điểm này..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal()">Hủy</button>
                <button class="btn btn-primary" onclick="savePoint()">Lưu</button>
            </div>
        </div>
    </div>

<script src="assets/js/main.js"></script>
<script src="assets/js/point_manage.js"></script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'988d8e9f66fa6034',t:'MTc1OTUwNjIyNy4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
