<?php
include 'connect.php';
include 'auth.php';
require_role('lecturer');

$userid = (int)$_SESSION['userid'];
$select = mysqli_query($connect, "
    SELECT module.m_id, module.code, module.name, module.department,
           user.fname, user.lname
    FROM module
    INNER JOIN lecture ON module.lecture = lecture.l_id
    INNER JOIN user ON lecture.userid = user.user_id
    WHERE user.user_id = '$userid'
    ORDER BY module.code
");

include 'header.php';
?>
<br>

<table>
    <tr>
        <th>Module code</th>
        <th>Module name</th>
        <th>Department</th>
        <th>Lecturer</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($select)): ?>
    <tr>
        <td><?= htmlspecialchars($row['code']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['department']) ?></td>
        <td><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></td>
        <td>
            <a href="viewmarks.php?module_id=<?= (int)$row['m_id'] ?>">view marks</a>
            <a href="insertmarks.php?module_id=<?= (int)$row['m_id'] ?>">insert marks</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($select) === 0): ?>
    <tr><td colspan="5">No modules assigned to you yet.</td></tr>
    <?php endif; ?>
</table>
<?php include 'footer.php'; ?>
