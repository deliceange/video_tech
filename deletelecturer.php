<?php
include 'connect.php';
include 'auth.php';
require_role('hr');

if (!isset($_GET['id'])) {
    header('Location: hrdashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$lec = mysqli_query($connect, "
    SELECT lecture.l_id, lecture.userid, user.pic
    FROM lecture
    INNER JOIN user ON lecture.userid = user.user_id
    WHERE user.user_id = '$id'
");
$row = mysqli_fetch_assoc($lec);

if (!$row) {
    header('Location: hrdashboard.php');
    exit;
}

$lId = (int)$row['l_id'];
$userId = (int)$row['userid'];

$moduleIds = [];
$res = mysqli_query($connect, "SELECT m_id FROM module WHERE lecture='$lId'");
while ($m = mysqli_fetch_assoc($res)) {
    $moduleIds[] = (int)$m['m_id'];
}

mysqli_begin_transaction($connect);
$ok = true;

foreach ($moduleIds as $mid) {
    if (!mysqli_query($connect, "DELETE FROM marks WHERE module='$mid'")) {
        $ok = false;
        break;
    }
}

if ($ok) {
    // modules cascade when lecture is deleted; also remove explicitly if needed
    foreach ($moduleIds as $mid) {
        mysqli_query($connect, "DELETE FROM module WHERE m_id='$mid'");
    }
    $ok = mysqli_query($connect, "DELETE FROM lecture WHERE l_id='$lId'")
        && mysqli_query($connect, "DELETE FROM user WHERE user_id='$userId'");
}

if ($ok) {
    mysqli_commit($connect);
    header('Location: hrdashboard.php');
    exit;
}

mysqli_rollback($connect);
http_response_code(500);
echo 'Failed to delete lecturer';
