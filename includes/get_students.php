<?php
header("Content-Type: application/json; charset=UTF-8");
include "config.php";

// Lấy tất cả học sinh từ database
$sql = "SELECT id, name, class, score, status FROM students";
$result = $conn->query($sql);

$students = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

echo json_encode($students, JSON_UNESCAPED_UNICODE);
$conn->close();
?>
