<?php
require_once "db_connect.php";

$sql = "SELECT id, fullname, email, username FROM users WHERE role = 'teacher'";
$result = $conn->query($sql);

$teachers = [];
while ($row = $result->fetch_assoc()) {
    $teachers[] = $row;
}

echo json_encode($teachers);
$conn->close();
?>
