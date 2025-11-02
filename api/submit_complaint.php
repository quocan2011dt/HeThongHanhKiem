<?php
require_once "db_connect.php";
session_start();
header('Content-Type: application/json; charset=utf-8');

$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id) { echo json_encode(['error'=>'not_logged_in']); exit; }

// find student id
$stmt = $conn->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$sid = $stmt->get_result()->fetch_assoc()['id'] ?? 0;
if (!$sid) { echo json_encode(['error'=>'no_student']); exit; }

$content = $_POST['content'] ?? '';
$image_path = null;
if (isset($_FILES['image']) && $_FILES['image']['error']===0) {
    $t = time();
    $fn = "uploads/complaint_{$t}_" . basename($_FILES['image']['name']);
    if (!is_dir(__DIR__ . '/../uploads')) mkdir(__DIR__ . '/../uploads', 0755, true);
    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . "/../$fn");
    $image_path = $fn;
}

$stmt = $conn->prepare("INSERT INTO complaints (student_id, content, image_path) VALUES (?, ?, ?)");
$stmt->bind_param("iss",$sid, $content, $image_path);
$stmt->execute();
echo json_encode(['ok'=>true]);
?>
