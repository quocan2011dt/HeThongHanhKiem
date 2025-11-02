<?php
// includes/db_connect.php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'student_system'; // chỉnh theo DB bạn import

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
// ... existing code ...
if ($conn->connect_error) {
    die("DB connect error: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
