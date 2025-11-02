<?php
// api/get_classes.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db_connect.php';

$check_teacher_col = false;
$col_check = $conn->query("SHOW COLUMNS FROM classes LIKE 'teacher_id'");
if ($col_check && $col_check->num_rows) $check_teacher_col = true;

if ($check_teacher_col) {
    $sql = "SELECT c.id, c.class_name, u.fullname AS teacher_name
            FROM classes c
            LEFT JOIN users u ON c.teacher_id = u.id
            ORDER BY c.class_name";
} else {
    $sql = "SELECT c.id, c.class_name, NULL AS teacher_name FROM classes c ORDER BY c.class_name";
}

$res = $conn->query($sql);
$out = [];
while ($r = $res->fetch_assoc()) $out[] = $r;
echo json_encode($out, JSON_UNESCAPED_UNICODE);
