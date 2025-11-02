<?php
// api/login.php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header("Location: ../login.php?error=missing");
    exit;
}

$stmt = $conn->prepare("SELECT id, username, password, fullname, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    header("Location: ../login.php?error=no_user");
    exit;
}

$user = $res->fetch_assoc();

// NOTE: nếu bạn đã hash password thì dùng password_verify($password, $user['password'])
if ($password === $user['password']) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];

    switch ($user['role']) {
        case 'admin':
            header('Location: ../dashboard_admin.php');
            break;
        case 'teacher':
            header('Location: ../dashboard_teacher.php');
            break;
        case 'class_monitor':
            header('Location: ../dashboard_classmonitor.php');
            break;
        case 'group_leader':
            header('Location: ../dashboard_groupleader.php');
            break;
        case 'student':
        default:
            header('Location: ../dashboard_student.php');
            break;
    }
    exit;
} else {
    header("Location: ../login.php?error=wrong_pass");
    exit;
}
