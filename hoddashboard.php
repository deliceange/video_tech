<?php
include 'connect.php';
include 'auth.php';
require_role('hod');

$select = mysqli_query($connect, "
    SELECT module.m_id, module.code, module.name, module.department,
           lecture.l_id, user.fname, user.lname, user.email
    FROM module
    INNER JOIN lecture ON module.lecture = lecture.l_id
    INNER JOIN user ON lecture.userid = user.user_id
    ORDER BY module.code
");

include 'header.php';
?>
<br>
<?php if (is_admin()): ?>
    <a href="admindashboard.php">admin home</a>
<?php endif; ?>
<a href="assignmodule.php">Assign Module</a>

<table>
    <tr>
        <th>Module code</th>
        <th>Module name</th>
        <th>Department</th>
        <th>Lecturer</th>
        <th>Lecturer email</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($select)): ?>
    <tr>
        <td><?= htmlspecialchars($row['code']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['department']) ?></td>
        <td><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td>
            <a href="updatemodule.php?id=<?= (int)$row['m_id'] ?>">update</a>
            <a class="btn-delete" href="deletemodule.php?id=<?= (int)$row['m_id'] ?>"
               onclick="return confirm('Delete this module and related marks?')">delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($select) === 0): ?>
    <tr><td colspan="6">No modules assigned yet.</td></tr>
    <?php endif; ?>
</table>
<?php include 'footer.php'; ?>
