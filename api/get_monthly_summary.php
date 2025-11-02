<?php
require_once "db_connect.php";

$month = $_GET['month'] ?? 'Tháng ' . date('n');

$sql = "SELECT 
            c.class_name,
            AVG(sc.conduct_score) AS avg_conduct,
            COUNT(CASE WHEN sc.conduct_score < 50 THEN 1 END) AS poor_students
        FROM scores sc
        JOIN students s ON sc.student_id = s.id
        JOIN classes c ON s.class_id = c.id
        WHERE sc.month = ?
        GROUP BY c.id
        ORDER BY c.class_name ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $month);
$stmt->execute();
$result = $stmt->get_result();

$summary = [];
while ($row = $result->fetch_assoc()) {
    $summary[] = $row;
}

echo json_encode($summary, JSON_UNESCAPED_UNICODE);
$conn->close();
?>