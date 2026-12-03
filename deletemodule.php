<?php
include 'connect.php';
include 'auth.php';
require_role('hod');

if (!isset($_GET['id'])) {
    header('Location: hoddashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$res = mysqli_query($connect, "SELECT m_id FROM module WHERE m_id='$id'");
if (mysqli_num_rows($res) === 0) {
    header('Location: hoddashboard.php');
    exit;
}

mysqli_begin_transaction($connect);
$ok = mysqli_query($connect, "DELETE FROM marks WHERE module='$id'")
    && mysqli_query($connect, "DELETE FROM module WHERE m_id='$id'");

if ($ok) {
    mysqli_commit($connect);
    header('Location: hoddashboard.php');
    exit;
}

mysqli_rollback($connect);
http_response_code(500);
echo 'Failed to delete module';
