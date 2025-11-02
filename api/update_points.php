<?php
require_once "db_connect.php";

$data = json_decode(file_get_contents("php://input"), true);

$student_id = $data['student_id'];
$month = $data['month'] ?? 'Tháng ' . date('n');
$conduct_score = $data['conduct_score'];
$comment = $data['comment'] ?? '';

$sql = "INSERT INTO scores (student_id, month, conduct_score, comment)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        conduct_score = VALUES(conduct_score),
        comment = VALUES(comment)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isis", $student_id, $month, $conduct_score, $comment);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
?>