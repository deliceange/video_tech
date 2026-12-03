<?php
include 'connect.php';
include 'auth.php';
require_role('register');

if (!isset($_GET['id'])) {
    header('Location: registerdashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$res = mysqli_query($connect, "
    SELECT student.s_id, student.email, user.user_id
    FROM student
    INNER JOIN user ON student.email = user.email
    WHERE student.s_id = '$id'
");
$row = mysqli_fetch_assoc($res);

if (!$row) {
    header('Location: registerdashboard.php');
    exit;
}

$sId = (int)$row['s_id'];
$userId = (int)$row['user_id'];

mysqli_begin_transaction($connect);
$ok = mysqli_query($connect, "DELETE FROM marks WHERE student='$sId'")
    && mysqli_query($connect, "DELETE FROM student WHERE s_id='$sId'")
    && mysqli_query($connect, "DELETE FROM user WHERE user_id='$userId'");

if ($ok) {
    mysqli_commit($connect);
    header('Location: registerdashboard.php');
    exit;
}

mysqli_rollback($connect);
http_response_code(500);
echo 'Failed to delete student';
