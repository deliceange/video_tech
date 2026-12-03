<?php
include 'connect.php';
include 'auth.php';
require_role('student');

$userid = (int)$_SESSION['userid'];
$select = mysqli_query($connect, "
    SELECT module.code, module.name, module.department, marks.marksnumber, marks.type
    FROM marks
    INNER JOIN module ON marks.module = module.m_id
    INNER JOIN student ON marks.student = student.s_id
    INNER JOIN user ON student.email = user.email
    WHERE user.user_id = '$userid'
    ORDER BY module.code, marks.type
");

include 'header.php';
?>
<br>

<table>
    <tr>
        <th>Module code</th>
        <th>Module name</th>
        <th>Department</th>
        <th>Mark</th>
        <th>Type</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($select)): ?>
    <tr>
        <td><?= htmlspecialchars($row['code']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['department']) ?></td>
        <td><?= htmlspecialchars((string)$row['marksnumber']) ?></td>
        <td><?= htmlspecialchars($row['type']) ?></td>
    </tr>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($select) === 0): ?>
    <tr><td colspan="5">No marks available yet.</td></tr>
    <?php endif; ?>
</table>
<?php include 'footer.php'; ?>
