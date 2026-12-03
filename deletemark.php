<?php
include 'connect.php';
include 'auth.php';
require_role('lecturer');

if (!isset($_GET['id'])) {
    header('Location: lecturerdashboard.php');
    exit;
}

$userid = (int)$_SESSION['userid'];
$id = (int)$_GET['id'];

$check = mysqli_query($connect, "
    SELECT marks.ma_id, marks.module
    FROM marks
    INNER JOIN module ON marks.module = module.m_id
    INNER JOIN lecture ON module.lecture = lecture.l_id
    WHERE lecture.userid = '$userid' AND marks.ma_id = '$id'
");
$row = mysqli_fetch_assoc($check);

if (!$row) {
    header('Location: lecturerdashboard.php');
    exit;
}

$moduleId = (int)$row['module'];
mysqli_query($connect, "DELETE FROM marks WHERE ma_id='$id'");
header('Location: viewmarks.php?module_id=' . $moduleId);
exit;
