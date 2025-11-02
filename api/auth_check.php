<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Optional: Kiểm tra role nếu cần
$allowed_roles = ['admin', 'teacher', 'class_monitor', 'group_leader', 'student'];
if (isset($role) && !in_array($_SESSION['role'], $allowed_roles)) {
    header('Location: no_permission.php');
    exit();
}
?>