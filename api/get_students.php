<?php
require_once "db_connect.php";

$sql = "
    SELECT u.id, u.fullname, u.username, u.email, s.student_code, s.gender, s.birth_year, s.status, c.class_name,
           sc.conduct_score
    FROM users u
    JOIN students s ON u.id = s.user_id
    LEFT JOIN classes c ON s.class_id = c.id
    LEFT JOIN scores sc ON s.id = sc.student_id
    WHERE u.role = 'student'
    ORDER BY u.fullname ASC
";

$result = $conn->query($sql);
$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode($students);
$conn->close();
?>