<?php
session_start();
if (!isset($_SESSION['userid'], $_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$role = $_SESSION['role'];
$map = [
    'admin' => 'admindashboard.php',
    'hr' => 'hrdashboard.php',
    'hod' => 'hoddashboard.php',
    'lecturer' => 'lecturerdashboard.php',
    'student' => 'studentdashboard.php',
    'register' => 'registerdashboard.php',
];

if (isset($map[$role])) {
    header('Location: ' . $map[$role]);
} else {
    header('Location: login.php');
}
exit;
