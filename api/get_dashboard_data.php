<?php
include 'db_connect.php';

$sql = "
SELECT 
    u.id,
    u.fullname,
    u.username,
    u.email,
    c.class_name,
    s.conduct_score,
    s.comment,
    s.month
FROM users u
JOIN students st ON u.id = st.user_id
LEFT JOIN classes c ON st.class_id = c.id
LEFT JOIN scores s ON st.id = s.student_id
WHERE u.role = 'student'
ORDER BY c.class_name, u.fullname
";

$result = $conn->query($sql);
$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($data);
$conn->close();
?>