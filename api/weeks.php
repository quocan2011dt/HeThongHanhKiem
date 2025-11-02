<?php
// api/weeks.php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');

$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['admin','teacher'])) { http_response_code(403); echo json_encode(['error'=>'forbidden']); exit; }

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $res = $conn->query("SELECT * FROM weeks ORDER BY week_no DESC");
    $out=[]; while($r=$res->fetch_assoc()) $out[]=$r; echo json_encode($out); exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $week_no = intval($data['week_no'] ?? 0);
    $start = $data['start_date'] ?? null;
    $end = $data['end_date'] ?? null;
    $created_by = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO weeks (week_no, start_date, end_date, created_by) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $week_no, $start, $end, $created_by);
    $stmt->execute();
    echo json_encode(['ok'=>true, 'id'=>$conn->insert_id]); exit;
}

if ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $put);
    $id = intval($put['id'] ?? 0);
    $week_no = intval($put['week_no'] ?? 0);
    $start = $put['start_date'] ?? null;
    $end = $put['end_date'] ?? null;
    $stmt = $conn->prepare("UPDATE weeks SET week_no=?, start_date=?, end_date=? WHERE id=?");
    $stmt->bind_param("issi",$week_no,$start,$end,$id);
    $stmt->execute();
    echo json_encode(['ok'=>true]); exit;
}
echo json_encode(['error'=>'method_not_supported']);
