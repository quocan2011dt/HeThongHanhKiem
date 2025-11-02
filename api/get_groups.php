<?php
require_once "db_connect.php";

$sql = "SELECT g.id, g.group_name, u.fullname AS leader_name, c.class_name
        FROM groups g
        JOIN users u ON g.leader_id = u.id
        JOIN classes c ON g.class_id = c.id";

$result = $conn->query($sql);
$groups = [];

while ($row = $result->fetch_assoc()) {
    $groups[] = $row;
}

echo json_encode($groups);
$conn->close();
?>
