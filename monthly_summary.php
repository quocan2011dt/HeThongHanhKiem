<?php
require_once "includes/auth_check.php";
require_once "api/db_connect.php";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tổng kết tháng</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/monthly_summary.css">
</head>
<body data-page="monthly-summary">
  <div class="sidebar">
    <h2>Tổng kết tháng</h2>
    <a href="dashboard_teacher.php">Dashboard</a>
    <a href="monthly_summary.php" class="active">Tổng kết</a>
  </div>
  <div class="main">
    <div class="card">
      <h2>Báo cáo tháng</h2>
      <table>
        <thead>
          <tr><th>Họ tên</th><th>Điểm tháng</th><th>Tích lũy</th><th>Nhận xét AI</th><th>Nhận xét GV</th></tr>
        </thead>
        <tbody id="summaryTable"><!-- SQL load --></tbody>
      </table>
      <button>Xuất báo cáo</button>
    </div>
  </div>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/monthly_summary.js"></script>
</body>
</html>
