<?php
// api/export_report.php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { http_response_code(403); die('forbidden'); }

$classname = $_GET['class'] ?? ''; // e.g., '9A1'
$week_no = intval($_GET['week'] ?? 0);

$filename = "report_".($classname?:'all')."_week{$week_no}_".date('Ymd_His').".csv";
header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename=\"$filename\"");

$out = fopen('php://output', 'w');
fputcsv($out, ['Student','Class','Week','Score','Violations','Remarks']);

$sql = "SELECT u.fullname, c.class_name, w.week_no, COALESCE(p.score,0) as score, GROUP_CONCAT(v.type SEPARATOR '; ') as violations
        FROM students s
        JOIN users u ON s.user_id = u.id
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN points p ON p.student_id = s.id
        LEFT JOIN weeks w ON p.week_id = w.id
        LEFT JOIN violations v ON v.student_id = s.id AND v.week_id = w.id
        WHERE c.class_name = ? OR ? = ''
        GROUP BY s.id, w.id";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $classname, $classname);
$stmt->execute();
$res = $stmt->get_result();
while($r=$res->fetch_assoc()) {
    fputcsv($out, [$r['fullname'],$r['class_name'],$r['week_no'],$r['score'],$r['violations'],'']);
}
fclose($out);
exit;
