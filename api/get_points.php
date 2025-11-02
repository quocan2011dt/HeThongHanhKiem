<?php
require_once "db_connect.php";
session_start();

$student_id = $_GET['student_id'] ?? null;

if (!$student_id) {
    echo json_encode(["error" => "Thiếu tham số student_id"]);
    exit;
}

$sql = "SELECT * FROM scores WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$scores = [];
while ($row = $result->fetch_assoc()) {
    $scores[] = $row;
}

echo json_encode($scores, JSON_UNESCAPED_UNICODE);
$conn->close();
?>