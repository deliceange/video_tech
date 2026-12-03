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

$markQuery = mysqli_query($connect, "
    SELECT marks.*, module.code, module.name, module.m_id,
           student.f_name, student.l_name
    FROM marks
    INNER JOIN module ON marks.module = module.m_id
    INNER JOIN student ON marks.student = student.s_id
    INNER JOIN lecture ON module.lecture = lecture.l_id
    WHERE lecture.userid = '$userid' AND marks.ma_id = '$id'
");
$mark = mysqli_fetch_assoc($markQuery);

if (!$mark) {
    header('Location: lecturerdashboard.php');
    exit;
}

$message = '';
if (isset($_POST['updatemark'])) {
    $marksnumber = (int)($_POST['marksnumber'] ?? -1);
    $type = trim($_POST['type'] ?? '');

    if ($marksnumber < 0 || $marksnumber > 100 || $type === '') {
        $message = 'Please enter a valid mark from 0 to 100 and type';
    } else {
        $typeSafe = mysqli_real_escape_string($connect, $type);
        $update = mysqli_query($connect, "
            UPDATE marks SET marksnumber='$marksnumber', type='$typeSafe'
            WHERE ma_id='$id'
        ");
        if ($update) {
            header('Location: viewmarks.php?module_id=' . (int)$mark['m_id']);
            exit;
        }
        $message = 'Marks were not updated';
    }
}

include 'header.php';
?>
<h3>Update Marks</h3>
<a href="viewmarks.php?module_id=<?= (int)$mark['m_id'] ?>">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="?id=<?= $id ?>" method="post">
    <p>Module: <?= htmlspecialchars($mark['code'] . ' - ' . $mark['name']) ?></p>
    <p>Student: <?= htmlspecialchars($mark['f_name'] . ' ' . $mark['l_name']) ?></p>

    <label for="marksnumber">Mark (0–100)</label>
    <input type="number" name="marksnumber" id="marksnumber" min="0" max="100"
           value="<?= (int)$mark['marksnumber'] ?>" required>

    <label for="type">Type</label>
    <input type="text" name="type" id="type" value="<?= htmlspecialchars($mark['type']) ?>" required>

    <input type="submit" value="Update marks" name="updatemark">
</form>
<?php include 'footer.php'; ?>
