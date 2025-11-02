<?php
// api/create_student.php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403); echo json_encode(['error'=>'forbidden']); exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$fullname = trim($data['fullname'] ?? '');
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');
$email = trim($data['email'] ?? '');
$class_id = intval($data['class_id'] ?? 0);

if (!$fullname || !$username || !$password) {
    http_response_code(400); echo json_encode(['error'=>'missing']); exit;
}

// check unique username
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s",$username);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    http_response_code(409); echo json_encode(['error'=>'username_exists']); exit;
}

// create user
$stmt = $conn->prepare("INSERT INTO users (username, password, fullname, email, role) VALUES (?, ?, ?, ?, 'student')");
$stmt->bind_param("ssss", $username, $password, $fullname, $email);
if (!$stmt->execute()) { http_response_code(500); echo json_encode(['error'=>'db']); exit; }
$user_id = $conn->insert_id;

// create student row
$student_code = strtoupper(substr($username,0,6));
$stmt = $conn->prepare("INSERT INTO students (user_id, class_id, student_code) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $class_id, $student_code);
$stmt->execute();

echo json_encode(['ok'=>true, 'user_id'=>$user_id]);
