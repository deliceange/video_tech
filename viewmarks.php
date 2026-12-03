<?php
include 'connect.php';
include 'auth.php';
require_role('lecturer');

if (!isset($_GET['module_id'])) {
    header('Location: lecturerdashboard.php');
    exit;
}

$userid = (int)$_SESSION['userid'];
$moduleId = (int)$_GET['module_id'];

$moduleQuery = mysqli_query($connect, "
    SELECT module.m_id, module.code, module.name, module.department
    FROM module
    INNER JOIN lecture ON module.lecture = lecture.l_id
    WHERE lecture.userid = '$userid' AND module.m_id = '$moduleId'
");
$module = mysqli_fetch_assoc($moduleQuery);

if (!$module) {
    header('Location: lecturerdashboard.php');
    exit;
}

$select = mysqli_query($connect, "
    SELECT marks.ma_id, marks.marksnumber, marks.type,
           student.f_name, student.l_name, student.email
    FROM marks
    INNER JOIN student ON marks.student = student.s_id
    WHERE marks.module = '$moduleId'
    ORDER BY student.f_name, student.l_name
");

include 'header.php';
?>
<h3>Marks for <?= htmlspecialchars($module['code'] . ' - ' . $module['name']) ?></h3>
<p>Department: <?= htmlspecialchars($module['department']) ?></p>
<br>
<a href="lecturerdashboard.php">back</a>
<a href="insertmarks.php?module_id=<?= $moduleId ?>">Insert Marks</a>

<table>
    <tr>
        <th>Student</th>
        <th>Email</th>
        <th>Mark</th>
        <th>Type</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($select)): ?>
    <tr>
        <td><?= htmlspecialchars($row['f_name'] . ' ' . $row['l_name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars((string)$row['marksnumber']) ?></td>
        <td><?= htmlspecialchars($row['type']) ?></td>
        <td>
            <a href="updatemarks.php?id=<?= (int)$row['ma_id'] ?>">update</a>
            <a class="btn-delete" href="deletemark.php?id=<?= (int)$row['ma_id'] ?>"
               onclick="return confirm('Delete this mark?')">delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($select) === 0): ?>
    <tr><td colspan="5">No marks for this module yet.</td></tr>
    <?php endif; ?>
</table>
<?php include 'footer.php'; ?>
