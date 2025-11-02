<?php
// api/get_student_points.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . "/db_connect.php";
session_start();

// Try session user -> student mapping
$studentId = null;
if (isset($_SESSION['user_id'])) {
    $uid = intval($_SESSION['user_id']);
    $r = $conn->query("SELECT id, class_id FROM students WHERE user_id = $uid LIMIT 1");
    if ($row = $r->fetch_assoc()) $studentId = intval($row['id']);
}

// allow testing via ?student_id=#
if (!$studentId && isset($_GET['student_id'])) {
    $studentId = intval($_GET['student_id']);
}

if (!$studentId) {
    echo json_encode(['error' => 'Thiếu tham số student_id']); exit;
}

// student basic info
$stmt = $conn->prepare("SELECT s.id, u.fullname, c.class_name FROM students s JOIN users u ON u.id = s.user_id LEFT JOIN classes c ON c.id = s.class_id WHERE s.id = ? LIMIT 1");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$res = $stmt->get_result();
$info = $res->fetch_assoc() ?: [];
$stmt->close();

// points / scores (weeks)
$points = [];
$pstmt = $conn->prepare("SELECT p.id, p.week_id, w.week_name, p.conduct_score, p.comment, p.created_at FROM points p LEFT JOIN weeks w ON w.id = p.week_id WHERE p.student_id = ? ORDER BY w.start_date DESC, p.id DESC");
$pstmt->bind_param("i", $studentId);
$pstmt->execute();
$pres = $pstmt->get_result();
while ($r = $pres->fetch_assoc()) $points[] = $r;
$pstmt->close();

// average score
$avgR = $conn->query("SELECT AVG(conduct_score) AS avg_score FROM points WHERE student_id = $studentId");
$avg = ($avgR->fetch_assoc()['avg_score'] ?? null);

echo json_encode([
    'fullname' => $info['fullname'] ?? '',
    'class_name' => $info['class_name'] ?? '',
    'points' => $points,
    'avg_score' => $avg !== null ? round($avg,1) : null
], JSON_UNESCAPED_UNICODE);

$conn->close();
